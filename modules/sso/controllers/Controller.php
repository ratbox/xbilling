<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\sso\controllers;

use app\models\Account;
use Yii;
use yii\web\Controller as YiiController;
use yii\web\UnauthorizedHttpException;

class Controller extends YiiController
{
	public $enableCsrfValidation = false;

	public function beforeAction($action)
	{
		if (!parent::beforeAction($action)) {
			return false;
		}

		$username = $_SERVER['PHP_AUTH_USER'] ?? null;
		$password = $_SERVER['PHP_AUTH_PW'] ?? null;

		if (!isset($username, $password) ||
			!hash_equals($_ENV['SSO_USERNAME'], $username) ||
			!hash_equals($_ENV['SSO_PASSWORD'], $password))
		{
			throw new UnauthorizedHttpException;
		}

		$identity = Account::findIdentity(Yii::$app->comsign->accountId);
		Yii::$app->user->setIdentity($identity);

		return true;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
