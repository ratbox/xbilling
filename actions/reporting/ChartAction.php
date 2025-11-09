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

use app\models\ReportQuery;
use Yii;
use yii\base\Action;
use yii\helpers\ArrayHelper;
use yii\web\Response;

class ChartAction extends Action
{
	public function getDatasets(): array
	{
		return [
			'mia' => [
				'backgroundColor' => 'rgb(111,66,193,.25)',
				'borderColor' => '#6f42c1',
				'borderWidth' => 1,
				'fill' => 'origin',
				'hidden' => true,
				'label' => 'MIA',
				'pointBackgroundColor' => '#6f42c1',
				'pointBorderColor' => '#6f42c1',
				'type' => 'line',
				'parsing' => false,
			],
			'sivt' => [
				'backgroundColor' => 'transparent',
				'borderColor' => '#000',
				'borderDash' => [2, 2],
				'borderWidth' => 1,
				'fill' => 'origin',
				'hidden' => true,
				'label' => 'SIVT',
				'pointBackgroundColor' => '#000',
				'pointBorderColor' => '#000',
				'type' => 'line',
				'parsing' => false,
			],
			'givt' => [
				'backgroundColor' => 'transparent',
				'borderColor' => '#dc3545',
				'borderDash' => [2, 2],
				'borderWidth' => 1,
				'fill' => 'origin',
				'hidden' => true,
				'label' => 'GIVT',
				'pointBackgroundColor' => '#dc3545',
				'pointBorderColor' => '#dc3545',
				'type' => 'line',
				'parsing' => false,
			],
			'safe_hits' => [
				'backgroundColor' => 'rgba(220,53,69,.25)',
				'borderColor' => '#dc3545',
				'borderWidth' => 1,
				'fill' => 'origin',
				'label' => Yii::t('app', 'Safe Hits'),
				'pointBackgroundColor' => '#dc3545',
				'pointBorderColor' => '#dc3545',
				'type' => 'line',
				'parsing' => false,
			],
			'money_hits' => [
				'backgroundColor' => 'rgba(43,203,150,.25)',
				'borderColor' => '#2bcb96',
				'borderWidth' => 1,
				'fill' => 'origin',
				'label' => Yii::t('app', 'Money Hits'),
				'pointBackgroundColor' => '#2bcb96',
				'pointBorderColor' => '#2bcb96',
				'type' => 'line',
				'parsing' => false,
			],
			'uniques' => [
				'backgroundColor' => 'transparent',
				'borderColor' => '#007bff',
				'borderDash' => [2, 2],
				'borderWidth' => 1,
				'fill' => 'origin',
				'label' => Yii::t('app', 'Uniques'),
				'pointBackgroundColor' => '#007bff',
				'pointBorderColor' => '#007bff',
				'type' => 'line',
				'parsing' => false,
			],
			'clicks' => [
				'backgroundColor' => 'rgba(0,123,255,.15)',
				'borderColor' => '#007bff',
				'borderWidth' => 1,
				'fill' => 'origin',
				'hidden' => false,
				'label' => Yii::t('app', 'Clicks'),
				'pointBackgroundColor' => '#007bff',
				'pointBorderColor' => '#007bff',
				'type' => 'line',
				'parsing' => false,
			],
		];
	}

	public function run()
	{
		$request = Yii::$app->request;
		$response = Yii::$app->response;
		$response->format = Response::FORMAT_JSON;
		$query = new ReportQuery;
		$query->scenario = 'report';
		$query->load($request->get());
		$query->group_by = ['date'];
		$query->metrics = [
			'clicks',
			'uniques',
			'money_hits',
			'safe_hits',
			'givt',
			'sivt',
			'mia',
		];
		$query->columns = ReportQuery::LOG_COLUMNS;
		if (!$query->validate()) {
			return [];
		}
		$rows = $query->computeFunnel(false)
			->orderBy(['date' => SORT_ASC])
			->createCommand()
			->queryAll();
		$data = [
			'clicks' => [],
			'uniques' => [],
			'money_hits' => [],
			'safe_hits' => [],
			'givt' => [],
			'sivt' => [],
			'mia' => [],
		];
		foreach ($rows as $row) {
			$date = $row['date'];
			foreach ($row as $col => $value) {
				if (is_numeric($value)) {
					$data[$col][] = [
						'x' => $date,
						'y' => (int)$value,
					];
				}
			}
		}
		$datasets = [];
		foreach ($this->datasets as $col => $dataset) {
			$dataset['data'] = $data[$col];
			$datasets[] = $dataset;
		}
		return [
			'data' => [
				'datasets' => $datasets,
				'labels' => ArrayHelper::getColumn($rows, 'date'),
			],
			'options' => [
				'maintainAspectRatio' => false,
				'plugins' => [
					'legend' => [
						'reverse' => true,
					],
					'tooltip' => [
						'mode' => 'index',
						'intersect' => true,
					],
				],
				'scales' => [
					'x' => [
						'gridLines' => [
							'borderDash' => [2, 2],
						],
						'ticks' => [
							'color' => '#000',
							'font' => [
								'family' => '"Space Mono", monospace',
							],
						],
					],
					'y' => [
						'beginAtZero' => true,
						'gridLines' => [
							'borderDash' => [2, 2],
						],
						'position' => 'left',
						'suggestedMax' => 10,
						'ticks' => [
							'color' => '#000',
							'font' => [
								'family' => '"Space Mono", monospace',
							],
							'stepSize' => 1,
						],
					],
				],
			],
		];
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
