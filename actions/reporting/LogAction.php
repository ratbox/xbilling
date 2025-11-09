<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\actions\reporting;

use app\models\Account;
use app\models\ReportEvent;
use app\models\ReportQuery;
use app\models\Stream;
use app\web\Action;
use app\widgets\datatables\ObjectColumn;
use app\widgets\ui\ASN;
use app\widgets\ui\CopyID;
use app\widgets\ui\CountryCode;
use app\widgets\ui\IPAddress;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\web\BadRequestHttpException;
use yii\web\Response;

class LogAction extends Action
{
	public $allowedMethods = ['GET'];
	public $allowGuest = true;

	public function run()
	{
		$request = Yii::$app->request;
		$response = Yii::$app->response;
		if ($request->isAjax) {
			$response->format = Response::FORMAT_JSON;
		}
		$query = new ReportQuery;
		$query->scenario = 'report';
		$query->load($request->get());
		$query->metrics = ReportQuery::FUNNEL_COLUMNS;
		$query->columns = ReportQuery::LOG_COLUMNS;

		if (!$query->validate()) {
			if ($request->isAjax) {
				return [
					'errors' => $query->errors,
					'data' => [], // make DataTables happy
				];
			}
			throw new BadRequestHttpException;
		}

		if (!$request->isAjax) {
			$data = $query->fetchLog()
				->orderBy([
					'timestamp' => SORT_ASC,
					'sequence' => SORT_ASC,
				])
				->limit(ReportQuery::MAX_API_ROWS)
				->createCommand()
				->setFormat('CSVWithNames')
				->execute()
				->getContent();
			return $response->sendContentAsFile($data, 'adspect_click_log.csv', [
				'mimeType' => 'text/csv',
				'inline' => false,
			]);
		}

		$data = $query->fetchLog()
			->orderBy([
				'timestamp' => SORT_DESC,
				'sequence' => SORT_DESC,
			])
			->limit(ReportQuery::MAX_LOG_ROWS)
			->createCommand()
			->queryAll();

/*
		$accounts = array_unique(ArrayHelper::getColumn($data, 'account_id'));
		$accounts = Account::map(['account_id' => $accounts]);
*/
		$streams = array_unique(ArrayHelper::getColumn($data, 'stream_id'));
		$streams = Stream::map(['stream_id' => $streams]);
		$isGuest = Yii::$app->user->isGuest;

		// TODO: iterate over $row instead of assuming what columns exist
		foreach ($data as &$row) {
			$sequence = (int)$row['sequence'];

			$timestamp = $row['timestamp'];
			$ip_address = $row['ip_address'];
			$timestamp = [
				'display' => Html::tag('span', Html::encode($timestamp), ['class' => 'text-monospace text-nowrap']),
				'sort' => "{$timestamp} {$ip_address} {$sequence}",
				'filter' => $timestamp,
			];

			$ip_address = [
				'display' => IPAddress::widget([
					'ip' => $ip_address,
				]),
				'sort' => $ip_address,
				'filter' => $ip_address,
			];

			$asn = $row['asn'];
			$asn = [
				'display' => ASN::widget([
					'asn' => $asn,
				]),
				'sort' => $asn,
				'filter' => 'AS' . $asn,
			];

/*
			$account = $row['account_id'];
			if (isset($accounts[$account])) {
				$account = [
					'display' => Html::a(Html::encode($accounts[$account]), ['account/update', 'id' => $account], [
						'class' => 'd-block text-monospace text-reset text-truncate',
						'style' => 'max-width: 300px;',
					]),
					'sort' => $accounts[$account],
					'filter' => "{$account} {$accounts[$account]}",
				];
			} else {
				$account = [
					'display' => Html::tag('s', Html::encode($account), [
						'class' => 'text-monospace text-nowrap text-light text-xs',
					]),
					'sort' => $account,
					'filter' => $account,
				];
			}
*/

/*
			$stream = new ObjectColumn([
				'names' => $streams,
				'id' => $row['stream_id'],
				'route' => ['stream/update'],
				'options' => [
					'class' => 'd-block font-weight-bold text-reset text-xs text-truncate',
					'style' => 'max-width: 300px;',
				],
			]);
*/
			///XXX
			$stream = $row['stream_id'];
			if (!isset($streams[$stream])) {
				$stream = [
					'display' => Html::tag('s', Html::encode($stream), [
						'class' => 'text-monospace text-nowrap text-light text-xs',
					]),
					'sort' => $stream,
					'filter' => $stream,
				];
			} elseif ($isGuest) {
				$stream = [
					'display' => Html::tag('div', Html::encode($streams[$stream]), [
						'class' => 'text-truncate text-xs',
						'style' => 'max-width: 300px;',
					]),
					'sort' => $streams[$stream],
					'filter' => $streams[$stream],
				];
			} else {
				$stream = [
					'display' => Html::a(Html::encode($streams[$stream]), ['stream/update', 'id' => $stream], [
						'class' => 'd-block font-weight-bold text-reset text-xs text-truncate',
						'style' => 'max-width: 300px;',
					]),
					'sort' => $streams[$stream],
					'filter' => "{$stream} {$streams[$stream]}",
				];
			}

			$country = CountryCode::widget([
				'code' => $row['country_code'],
			]);
			$os = Html::tag('span', Html::encode($row['os']), [
				'class' => 'text-monospace text-nowrap',
			]);
			$browser = Html::tag('span', Html::encode($row['browser']), [
				'class' => 'text-monospace text-nowrap',
			]);
			$engine = Html::tag('span', Html::encode($row['engine']), [
				'class' => 'text-monospace text-nowrap',
			]);

			$languages = $row['languages'];
			if (empty($languages)) {
				$languages = Html::tag('span', '‒', [
					'class' => 'text-light',
				]);
			} else {
				if (count($languages) > 8) {
					$more = count($languages) - 8;
					$languages = array_slice($languages, 0, 8);
					$languages[] = "+{$more}&hellip;";
				}
				$languages = Html::tag('span', Html::encode(implode(' ', $languages), false), [
					'class' => 'text-monospace text-nowrap text-xs',
				]);
			}

			$sub_id = trim($row['sub_id']);
			$sub_id = [
				'display' => CopyID::widget([
					'data' => $sub_id,
					'length' => 15,
					'options' => [
						'class' => ['text-monospace'],
						'data-placement' => 'left',
					],
				]),
				'sort' => $sub_id,
				'filter' => $sub_id,
			];

			$click_id = trim($row['click_id']);
			$click_id = [
				'display' => CopyID::widget([
					'data' => $click_id,
					'length' => -15,
					'options' => [
						'class' => ['text-monospace'],
						'data-placement' => 'left',
					],
				]),
				'sort' => $click_id,
				'filter' => $click_id,
			];

			$cost = $row['cost'];
			if ($cost) {
				$cost = Html::tag('span', Html::encode(round($row['cost'], 4)), [
					'class' => 'text-monospace',
				]);
			} else {
				$cost = Html::tag('span', '‒', ['class' => 'text-light']);
			}

			if ($row['mode'] === 'White') {
				$row['mode'] = 'Safe'; // XXX
			}
			$mode = Html::tag('span', Html::encode(Yii::t('stream', $row['mode'])), [
				'class' => 'font-weight-bold text-xs text-uppercase text-nowrap',
			]);

			$DT_RowClass = '';

			if ($sequence === ReportEvent::SEQUENCE_CONVERSION) {
				$status = Html::encode(Yii::t('app', 'Conversion'));
				$_icon = '<i class="fa-solid fa-circle-plus"></i>';
				$DT_RowClass = 'border-primary bg-primary-light';
			} elseif ($row['target']) {
				$status = Yii::t('stream', 'Money #{0}', $row['target']);
				$_icon = '<i class="fa-solid fa-circle-check"></i>';
				$DT_RowClass = 'border-success bg-success-light';
			} elseif ($row['mode'] === 'Filter' && $sequence === ReportEvent::SEQUENCE_CLICK &&
				      $row['target'] === 0 && empty($row['tags'])) {
				$status = Yii::t('app', 'Acquiring JS fingerprint');
				$DT_RowClass = 'text-light';
			} else {
				$status = Yii::t('stream', 'Safe');
				$_icon = '<i class="fa-solid fa-circle-xmark"></i>';
				$DT_RowClass = 'border-danger bg-danger-light';
			}

			if ($row['mode'] !== 'Filter' && $sequence !== ReportEvent::SEQUENCE_CONVERSION) {
				$_icon = '<i class="fa-solid fa-circle-exclamation"></i>';
				$DT_RowClass = 'border-warning bg-warning-light';
			}

			if (isset($_icon)) {
				$status = Html::tag('span', $_icon . ' ' . Html::encode($status), [
					'class' => 'font-weight-bold text-uppercase text-nowrap colored',
				]);
				unset($_icon);
			} else {
				$status = Html::tag('span', Html::encode($status), [
					'class' => 'text-xs text-nowrap',
				]);
			}

			if ($sequence !== ReportEvent::SEQUENCE_CONVERSION) {
				$tags = $row['tags'];
				foreach ($tags as &$tag) {
					$tag = Html::encode($query->getTagDescription($tag), false);
				}
				$tags = array_unique($tags);
				if (!empty($tags)) {
					sort($tags);
					$status .= Html::ul($tags, [
						'encode' => false,
						'class' => 'list-unstyled m-0 text-xs',
						'itemOptions' => [
							'class' => 'text-nowrap',
						],
					]);
				}
			}

			$row = compact(
				'DT_RowClass',
				'timestamp',
				'ip_address',
				'asn',
//				'account',
				'stream',
				'country',
				'os',
				'browser',
				'engine',
				'languages',
				'cost',
				'sub_id',
				'click_id',
				'mode',
				'status'
			);
		}

		return compact('data');
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
