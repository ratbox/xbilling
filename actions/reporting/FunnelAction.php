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
use app\models\ReportQuery;
use app\models\Stream;
use app\web\Action;
use app\widgets\ui\ASN;
use app\widgets\ui\CopyID;
use app\widgets\ui\CountryCode;
use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\web\BadRequestHttpException;
use yii\web\Response;

class FunnelAction extends Action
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
			$content = $query->computeFunnel(false)
				->createCommand()
				->setFormat('CSVWithNames')
				->execute()
				->getContent();
			return $response->sendContentAsFile($content, 'adspect_funnel.csv', [
				'mimeType' => 'text/csv',
				'inline' => false,
			]);
		}

		$funnel = $query->computeFunnel(true)
			->createCommand();
		$rows = $funnel->queryAll();
		$total = $funnel->getTotals();

		$groupBy = array_flip($query->group_by);
		if (isset($groupBy[ReportQuery::GROUP_BY_ACCOUNT_ID])) {
			if (Yii::$app->user->can('view accounts')) {
				$accounts = array_unique(ArrayHelper::getColumn($rows, 'account_id'));
				$accounts = Account::map(['account_id' => $accounts]);
			} else {
				unset($groupBy[ReportQuery::GROUP_BY_ACCOUNT_ID]);
			}
		}
		if (isset($groupBy[ReportQuery::GROUP_BY_STREAM_ID])) {
			$streams = array_unique(ArrayHelper::getColumn($rows, 'stream_id'));
			$streams = Stream::map(['stream_id' => $streams]);
		}

		$isGuest = Yii::$app->user->isGuest;
		$data = [];

		// TODO: rewrite, this is cluttered and ugly
		// TODO: iterate over $row instead of assuming what columns exist
		foreach ($rows as $row) {
			$result = [];

			foreach (ReportQuery::groupBy() as $column => $_) {
				if (!isset($groupBy[$column])) {
					$result[$column] = null;
					continue;
				}

				$value = $row[$column];
				unset($class);

				switch ($column) {
				case 'date':
					$class = 'text-monospace text-nowrap';
					break;

				case ReportQuery::GROUP_BY_ACCOUNT_ID:
					if (isset($accounts[$value])) {
						$result[$column] = Html::a(Html::encode($accounts[$value]), ['account/update', 'id' => $value], [
							'class' => 'text-monospace text-dark',
						]);
					} else {
						$result[$column] = Html::tag('s', Html::encode($value), [
							'class' => 'text-monospace text-nowrap text-light text-xs',
						]);
					}
					continue 2;

				case ReportQuery::GROUP_BY_STREAM_ID:
					if (!isset($streams[$value])) {
						$result[$column] = Html::tag('s', Html::encode($value), [
							'class' => 'text-monospace text-nowrap text-light text-xs',
						]);
					} elseif ($isGuest) {
						$result[$column] = Html::tag('div', Html::encode($streams[$value]), [
							'class' => 'text-truncate text-xs',
							'style' => 'max-width: 300px;',
						]);
					} else {
						$result[$column] = Html::a(Html::encode($streams[$value]), ['stream/update', 'id' => $value], [
							'class' => 'd-block font-weight-bold text-xs text-dark text-truncate',
							'style' => 'max-width: 300px;',
						]);
					}
					continue 2;

				case ReportQuery::GROUP_BY_ASN:
					$result[$column] = ASN::widget([
						'asn' => $value,
					]);
					continue 2;

				case ReportQuery::GROUP_BY_COUNTRY_CODE:
					$result[$column] = CountryCode::widget([
						'code' => $value,
					]);
					continue 2;

				case ReportQuery::GROUP_BY_SUB_ID:
					$result[$column] = CopyID::widget([
						'data' => $value,
						'length' => 30,
						'options' => [
							'class' => ['text-monospace'],
							'data' => ['placement' => 'right'],
						],
					]);
					continue 2;

				case ReportQuery::GROUP_BY_OS:
				case ReportQuery::GROUP_BY_BROWSER:
				case ReportQuery::GROUP_BY_ENGINE:
					$class = 'text-monospace text-nowrap';
					break;

				case ReportQuery::GROUP_BY_TAG:
					$result[$column] = Html::tag('span', Html::encode($query->getTagDescription($value), false), [
						'class' => 'text-nowrap text-xs',
					]);
					continue 2;

				case ReportQuery::GROUP_BY_TARGET:
					if ($value) {
						$result[$column] = Html::tag('span', '<i class="fas fa-check-circle"></i> ' . Html::encode(Yii::t('stream', 'Money #{0}', $row['target'])), [
							'class' => 'font-weight-bold text-uppercase text-nowrap text-success',
						]);
					} else {
						$result[$column] = Html::tag('span', '<i class="fas fa-times-circle"></i> ' . Html::encode(Yii::t('stream', 'Safe')), [
							'class' => 'font-weight-bold text-uppercase text-nowrap text-danger',
						]);
					}
					continue 2;

				case ReportQuery::GROUP_BY_MODE:
					$value = Yii::t('stream', $value);
					break;

				default:
					$class = 'text-monospace';
					break;
				}

				// XXX: ugly, get rid of this and switch to ReportRecord model
				if (isset($class)) {
					$result[$column] = Html::tag('span', Html::encode($value), compact('class'));
				} else {
					$result[$column] = Html::encode($value);
				}
			}

			foreach (ReportQuery::FUNNEL_COLUMNS as $aggregate) {
				$result[$aggregate] = [
					'_' => self::renderAggregate($row, $aggregate, $total),
					'sort' => $row[$aggregate],
				];
			}

			$data[] = $result;
		}

		/* TODO: this should be kept around for some time, then removed once all users reload their pages */
		$extra = self::getExtra($groupBy, $total);

		/* TODO: try using round() in ClickHouse query instead */
		foreach ($total as &$value) {
			$value = round($value, 2);
		}

		$total['quality'] = Yii::$app->formatter->asPercent($total['quality']);
		$total['roi'] = Yii::$app->formatter->asPercent($total['roi']);

		return compact('data', 'extra', 'total'); // TODO: use "total" instead of "extra"
	}

	/* TODO: this should be kept around for some time, then removed once all users reload their pages */
	private static function getExtra(array $groupBy, array $total): array
	{
		$extra = [];

		/* Hide columns that are not part of the query's GROUP BY clause */
		foreach (ReportQuery::groupBy() as $column => $_) {
			$extra[] = isset($groupBy[$column]);
		}

		foreach (ReportQuery::FUNNEL_COLUMNS as $aggregate) {
			$extra[] = self::renderAggregate($total, $aggregate);
		}

		return $extra;
	}

	private static function renderAggregate(array $row, string $aggregate, array $total = null)
	{
		$value = $row[$aggregate];
		$format = ReportQuery::FORMATS[$aggregate] ?? null;

		if ($format === 'percent') {
			$display = Yii::$app->formatter->asPercent($value, 2);
		} else {
			$display = round($value, 2);
		}

		$display = Html::encode($display);
		$class = ['text-monospace', 'text-nowrap'];

		switch ($aggregate) {
		case 'cpc':
			$addon = round($value * 1000, 2);
			break;
		case 'clicks':
			if (isset($total['clicks'])) {
				$addon = Yii::$app->formatter->asPercent(self::cappedRatio($value, $total['clicks']));
			}
			break;
		case 'expenses':
		case 'quality':
		case 'cr':
		case 'cpa':
		case 'epl':
		case 'ecpm':
			$addon = null;
			break;
		case 'revenue':
		case 'profit':
		case 'roi':
			switch ($value <=> 0) {
			case -1:
				$class[] = 'text-danger';
				break;
			case 1:
				$class[] = 'text-success';
				break;
			}
			$addon = null;
			break;
		default:
			if (isset($row['clicks'])) {
				$addon = Yii::$app->formatter->asPercent(self::cappedRatio($value, $row['clicks']));
			}
			break;
		}

		if (isset($addon)) {
			$display .= ' ' . Html::tag('small', ' / ' . $addon, [
				'class' => 'text-light',
			]);
		}

		return Html::tag('span', $display, compact('class'));
	}

	private static function cappedRatio($dividend, $divisor): float
	{
		if ($divisor) {
			$ratio = $dividend / $divisor;

			if ($ratio <= 1.0) {
				return $ratio;
			}
		}

		return 1.0;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
