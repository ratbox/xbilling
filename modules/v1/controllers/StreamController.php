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

use app\models\Account;
use app\models\Stream;
use app\rest\ActiveController;
use Yii;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;

class StreamController extends ActiveController
{
	public $modelClass = Stream::class;
	public $createScenario = 'create';
	public $updateScenario = 'update';

	public function actions(): array
	{
		$actions = parent::actions();
		$actions = ArrayHelper::merge($actions, [
/* TODO:
			'index' => [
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
			],
*/
			'file' => 'app\actions\stream\FileAction',
			'script' => 'app\actions\stream\ScriptAction',
			'ip-blacklist' => [
				'class' => 'app\modules\v1\actions\IPASNListAction',
				'modelClass' => $this->modelClass,
				'keyPrefix' => 'black',
				'checkAccess' => [$this, 'checkAccess'],
			],
			'ip-whitelist' => [
				'class' => 'app\modules\v1\actions\IPASNListAction',
				'modelClass' => $this->modelClass,
				'keyPrefix' => 'white',
				'checkAccess' => [$this, 'checkAccess'],
			],
		]);
		return $actions;
	}

	public function permissions(): array
	{
		return [
			'view' => 'update stream',
			'create' => 'create stream',
			'update' => 'update stream',
			'replace' => 'update stream',
			'copy' => 'copy stream',
			'delete' => 'delete stream',
			'file' => 'update stream',
			'script' => 'update stream',
			'ip-blacklist' => 'update stream',
			'ip-whitelist' => 'update stream',
			'map' => 'manage comsign',
		];
	}

	public function actionMap(string $id = null): array
	{
		if (isset($id)) {
			$account = Account::findOne($id);
			if (!isset($account)) {
				throw new NotFoundHttpException('Object not found: ' . $id);
			}
		} else {
			$account = Yii::$app->user->identity;
		}
		return Stream::map(['account_id' => $account->account_id]);
	}

	public function prepareSearchQuery(ActiveQuery $query, array $requestParams): ActiveQuery
	{
		$query->andWhere(['account_id' => Yii::$app->user->id]);
		if (isset($requestParams['name'])) {
			$query->andFilterWhere(['like', 'name', $requestParams['name']]);
		}
		if (isset($requestParams['group'])) {
			if ($requestParams['group'] === 'archive') {
				$query->andWhere(['not', ['archived_at' => null]]);
			} else {
				$query->andWhere(['archived_at' => null]);
			}
		}
		return $query;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
