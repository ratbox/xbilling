<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\commands;

use app\clickhouse\Input;
use app\helpers\Console;
use app\models\ReportEvent;
use kak\clickhouse\Expression;
use kak\clickhouse\Query;
use Yii;
use yii\console\Controller;

class ReportingController extends Controller
{
	private const QUEUE_CLICKS = 'queue_clicks';
	private const QUEUE_CONVERSIONS = 'queue_conversions';

	public function actionIndex(): void
	{
		$this->actionQueueClicks();
		$this->actionQueueConversions();
	}

	public function actionQueueClicks(string $key = self::QUEUE_CLICKS): void
	{
		$count = Yii::$app->redis->llen($key);
		if ($count) {
			Console::output("$count pending clicks in Redis list '$key'");
		}
	}

	public function actionQueueConversions(string $key = self::QUEUE_CONVERSIONS): void
	{
		$count = Yii::$app->redis->llen($key);
		if ($count) {
			Console::output("$count pending conversions in Redis list '$key'");
		}
	}

	public function actionInsertEvents(): void
	{
		$this->actionInsertClicks();
		$this->actionInsertConversions();
	}

	public function actionInsertClicks(string $key = self::QUEUE_CLICKS): void
	{
		$clickhouse = Yii::$app->clickhouse;
		$command = $clickhouse->createCommand()
			->setFormat('JSONEachRow')
			->insert(ReportEvent::tableName(), (new Query)
				->select([
					'timestamp'    => 'timestamp',
					'ip_address'   => 'IPv6StringToNum(ip_address)',
					'asn'          => 'asn',
					'remote_port'  => 'remote_port',
					'account_id'   => 'account_id',
					'stream_id'    => 'stream_id',
					'visitor_id'   => 'visitor_id',
					'country_code' => 'country_code',
					'os'           => 'os',
					'browser'      => 'browser',
					'engine'       => 'engine',
					'languages'    => 'languages',
					'cost'         => 'round(toDecimal64OrZero(cost, 13), 4)', // TODO: 8 decimals for crypto
					'sub_id'       => 'sub_id',
					'click_id'     => 'click_id',
					'mode'         => 'mode',
					'sequence'     => 'sequence',
					'target'       => 'target',
					'tags'         => 'tags',
				])
				->from(new Input($clickhouse->schema, [
					'timestamp'    => 'DateTime',
					'ip_address'   => 'String',
					'asn'          => 'UInt32',
					'remote_port'  => 'UInt16',
					'account_id'   => 'UUID',
					'stream_id'    => 'UUID',
					'visitor_id'   => 'UInt64',
					'country_code' => 'FixedString(2)',
					'os'           => 'String',
					'browser'      => 'String',
					'engine'       => 'String',
					'languages'    => 'Array(String)',
					'cost'         => 'String',
					'sub_id'       => 'String',
					'click_id'     => 'String',
					'mode'         => 'String',
					'sequence'     => 'UInt8',
					'target'       => 'UInt8',
					'tags'         => 'Array(String)',
				])));

		$count = $this->atomicHandleRedisList($key, function (array $events) use ($command) {
			$jsonl = implode("\n", $events);
			$command->executeWithData($jsonl);
		});
		if ($count) {
			Console::output("Inserted $count clicks into ClickHouse from Redis list '$key'");
		}
	}

	public function actionInsertConversions(string $key = self::QUEUE_CONVERSIONS): void
	{
		$command = Yii::$app->clickhouse->createCommand()
			->insert(ReportEvent::tableName(), (new Query)
				->select([
					'timestamp'    => 'timestamp',
					'ip_address'   => 'ip_address',
					'asn'          => 'asn',
					'remote_port'  => 'remote_port',
					'account_id'   => 'account_id',
					'stream_id'    => 'stream_id',
					'country_code' => 'country_code',
					'os'           => 'os',
					'browser'      => 'browser',
					'engine'       => 'engine',
					'languages'    => 'languages',
					'cost'         => 'round(toDecimal64OrZero(cost, 13), 4)', // TODO: 8 decimals for crypto
					'sub_id'       => 'sub_id',
					'click_id'     => 'click_id',
					'mode'         => 'mode',
					'sequence'     => ReportEvent::SEQUENCE_CONVERSION,
					'target'       => 'target',
					'tags'         => 'tags',
				])
				->from('conversion')
				->innerJoin([
					'click' => (new Query)
						->select([
							'ip_address'   => 'ip_address',
							'asn'          => 'asn',
							'remote_port'  => 'remote_port',
							'account_id'   => 'account_id',
							'stream_id'    => 'stream_id',
							'country_code' => 'country_code',
							'os'           => 'os',
							'browser'      => 'browser',
							'engine'       => 'engine',
							'languages'    => 'languages',
							'sub_id'       => 'sub_id',
							'click_id'     => 'click_id',
							'mode'         => 'mode',
							'target'       => 'target',
							'tags'         => 'tags',
						])
						->from(ReportEvent::tableName())
						->where([
							'in', ['account_id', 'click_id'], (new Query)
								->select(['account_id', 'click_id'])
								->distinct()
								->from('conversion'),
						])
						->andWhere(['!=', 'sequence', ReportEvent::SEQUENCE_CONVERSION])
						->orderBy(['timestamp' => SORT_DESC])
						->limitBy(1, ['account_id', 'click_id']),
				], [
					'and',
					['conversion.account_id' => new Expression('click.account_id')],
					['conversion.click_id'   => new Expression('click.click_id')],
				]));

		$count = $this->atomicHandleRedisList($key, function (array $events) use ($command) {
			$jsonl = implode("\n", $events);
			$command->executeWithData(['conversion' => $jsonl], [
				'conversion_format' => 'JSONEachRow',
				'conversion_structure' => Input::buildStructure($command->db->schema, [
					'timestamp'  => 'DateTime',
					'account_id' => 'UUID',
					'cost'       => 'String',
					'click_id'   => 'String',
				]),
			]);
		});
		if ($count) {
			Console::output("Inserted $count conversions into ClickHouse from Redis list '$key'");
		}
	}

	private function atomicHandleRedisList(string $key, callable $handler): int
	{
		$redis = Yii::$app->redis;
		$handleList = function ($key) use ($redis, $handler) {
			$events = $redis->lrange($key, 0, -1);
			if (!empty($events)) {
				$handler($events);
			}
			$redis->del($key);
			return count($events);
		};
		$count = 0;
		if (Yii::$app->mutex->acquire($this->id)) {
			try {
				$processingKey = $key . '_processing';
				$count = $handleList($processingKey);
				if ($redis->exists($key)) {
					$redis->rename($key, $processingKey);
					$count += $handleList($processingKey);
				}
			} finally {
				Yii::$app->mutex->release($this->id);
			}
		}
		return $count;
	}

	// TODO: replace by click ID search in UI
	public function actionGetEvents(...$clickIds): void
	{
		if (!empty($clickIds)) {
			$rows = ReportEvent::find()
				->select('*')
				->where(['click_id' => array_unique($clickIds)])
				->orderBy(['timestamp' => SORT_ASC])
				->createCommand()
				->queryAll();
			foreach ($rows as $row) {
				Console::outputJson($row);
			}
		}
	}

	public function actionDeleteOrphans(): void
	{
		Yii::$app->clickhouse
			->createCommand()
			->delete(ReportEvent::tableName(), 'stream_id NOT IN (SELECT stream_id FROM adspect.stream)')
			->execute();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
