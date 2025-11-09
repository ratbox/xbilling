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

use app\models\Team;
use app\rest\ActiveController;
use Yii;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;

class TeamController extends ActiveController
{
	public $modelClass = Team::class;
	public $createScenario = 'create';
	public $updateScenario = 'update';

	public function actions(): array
	{
		$actions = parent::actions();
		$actions = ArrayHelper::merge($actions, [
			'index' => [
/* TODO:
				'dataFilter' => [
					'class' => 'yii\data\DataFilter',
					'searchModel' => [
						'class' => 'yii\base\DynamicModel',
						'attributes' => [
							'name' => 'string',
							'is_enabled' => 'boolean',
						],
						'rules' => [
							['name', 'string'],
							['is_enabled', 'boolean'],
						],
					],
				],
*/
			],
		]);
		return $actions;
	}

	public function permissions(): array
	{
		return [
			'view' => 'update team',
			'create' => 'create team',
			'update' => 'update team',
			'replace' => 'update team',
			'copy' => 'copy team',
			'delete' => 'delete team',
		];
	}

	public function prepareSearchQuery(ActiveQuery $query, array $requestParams): ActiveQuery
	{
		// TODO: Yii::$app->user->identity->getTeams()->where
		return $query->andWhere(['account_id' => Yii::$app->user->id]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
