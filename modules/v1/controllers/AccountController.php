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

use app\rest\ActiveController;
use yii\helpers\ArrayHelper;

class AccountController extends ActiveController
{
	public $modelClass = 'app\models\Account';
	public $createScenario = 'create';
	public $updateScenario = 'update';

	public function actions(): array
	{
		$actions = parent::actions();
		$actions = ArrayHelper::merge($actions, [
			'index' => [
				'class' => 'app\modules\v1\actions\account\IndexAction',
			],
			'view' => [
				'class' => 'app\modules\v1\actions\account\ViewAction',
			],
			'ip-blacklist' => [
				'class' => 'app\modules\v1\actions\IPASNListAction',
				'modelClass' => $this->modelClass,
				'keyPrefix' => ['black', 'account'],
				'checkAccess' => [$this, 'checkAccess'],
			],
			'ip-whitelist' => [
				'class' => 'app\modules\v1\actions\IPASNListAction',
				'modelClass' => $this->modelClass,
				'keyPrefix' => ['white', 'account'],
				'checkAccess' => [$this, 'checkAccess'],
			],
		]);
		return $actions;
	}

	public function permissions(): array
	{
		return [
			'view' => 'update account',
			'create' => 'create account',
			'update' => 'update account',
			'ip-blacklist' => 'update account',
			'ip-whitelist' => 'update account',
		];
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
