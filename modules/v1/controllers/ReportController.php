<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\v1\controllers;

use app\models\ReportQuery;
use app\rest\ActiveController;
use Yii;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;
use yii\web\Response;

class ReportController extends ActiveController
{
	public $modelClass = ReportQuery::class;
	public $createScenario = 'create';
	public $updateScenario = 'update';

	public function behaviors(): array
	{
		$behaviors = parent::behaviors();
		$behaviors['contentNegotiator'] = [
			'class' => 'yii\filters\ContentNegotiator',
			'formats' => [
				'application/json' => Response::FORMAT_JSON,
			],
			'formatParam' => null,
		];
		return $behaviors;
	}

	public function actions(): array
	{
		$actions = parent::actions();
		$actions = ArrayHelper::merge($actions, [
			'funnel' => [
				'class' => 'app\modules\v1\actions\ReportFunnelAction',
				'checkAccess' => [$this, 'checkAccess'],
			],
			'log' => [
				'class' => 'app\modules\v1\actions\ReportLogAction',
				'checkAccess' => [$this, 'checkAccess'],
			],
		]);
		return $actions;
	}

	protected function verbs(): array
	{
		$verbs = parent::verbs();
		$verbs['funnel'] = ['GET'];
		$verbs['log'] = ['GET'];
		return $verbs;
	}

	public function permissions(): array
	{
		return [
			'view' => 'update report query',
			'create' => 'create report query',
			'update' => 'update report query',
			'replace' => 'update report query',
			'copy' => 'copy report query',
			'delete' => 'delete report query',
		];
	}

	public function prepareSearchQuery(ActiveQuery $query, array $requestParams): ActiveQuery
	{
		return $query->andWhere(['owner_id' => Yii::$app->user->id]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
