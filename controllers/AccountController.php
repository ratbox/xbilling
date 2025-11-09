<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\controllers;

use app\web\Controller;

class AccountController extends Controller
{
	public function actions(): array
	{
		return [
			'index' => 'app\actions\account\IndexAction',
			'create' => [
				'class' => 'app\web\ModelCreateAction',
				'actionPermission' => 'create account',
				'modelClass' => 'app\models\Account',
				'scenario' => 'create',
				'view' => 'edit',
			],
			'update' => [
				'class' => 'app\web\ModelUpdateAction',
				'defaultId' => 'self',
				'modelClass' => 'app\models\Account',
				'modelPermission' => 'update account',
				'scenario' => 'update',
				'view' => 'edit',
			],
			'reset-access-token' => 'app\actions\account\ResetAccessTokenAction',
			'logout' => 'app\actions\account\LogoutAction',
		];
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
