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
use app\models\datatables\ReportQuery as DTReportQuery;
use app\models\ReportQuery;
use app\models\Stream;
use app\widgets\datatables\DataTableAction;
use Yii;
use yii\helpers\Html;
use yii\web\Response;

class IndexAction extends DataTableAction
{
	public $allowedMethods = ['GET'];
	public $allowGuest = true;
	public $scenario = 'index';

	public function run()
	{
		$request = Yii::$app->request;
		if ($request->isAjax) {
			Yii::$app->response->format = Response::FORMAT_JSON;
			return parent::run();
		}
		$user = Yii::$app->user;
		$query = new ReportQuery;
		$query->scenario = 'render';
		$query->date_from = 'today';
		$query->date_to = 'today +1 week';
		if (!$user->isGuest) {
			$query->group_by = [ReportQuery::GROUP_BY_STREAM_ID];
		}
		$query->metrics = ReportQuery::FUNNEL_COLUMNS;
		$query->columns = ReportQuery::LOG_COLUMNS;
		$query->load($request->get());
		$query->validate();

		if ($user->isGuest) {
			$accounts = [];
			$streams = [];
		} else {
			$accounts = Account::map(['or',
				['account_id' => $user->id],
				['account_id' => $query->account_id],
			]);
			$streams = Stream::map(['or',
				['account_id' => $user->id, 'archived_at' => null],
				['stream_id' => $query->stream_id],
			]);
		}

		$headers = [];
		$columns = [];

		foreach (ReportQuery::groupBy() as $name => $label) {
			$headers[] = [Html::encode($label), ['class' => 'text-nowrap']]; // XXX
			$columns[] = ['data' => $name];
		}
		foreach (ReportQuery::FUNNEL_COLUMNS as $aggregate) {
			$headers[] = [
				Html::encode(Yii::t('app', ReportQuery::AGG_LABELS[$aggregate])) . '<sup>?</sup>',
				[
					'class' => 'text-nowrap',
					'title' => Yii::t('app', ReportQuery::TOOLTIPS[$aggregate]),
					'data' => ['toggle' => 'tooltip'],
				],
			];
			$columns[] = [
				'type' => 'num',
				'data' => [
					'_' => "{$aggregate}._",
					'sort' => "{$aggregate}.sort",
				],
			];
		}

		return $this->controller->render('index', [
			'query' => $query,
			'accounts' => $accounts,
			'streams' => $streams,
			'headers' => $headers,
			'columns' => $columns,
		]);
	}

	protected function loadModels(): array
	{
		return DTReportQuery::find()
			->where(['owner_id' => Yii::$app->user->id])
			->all();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
