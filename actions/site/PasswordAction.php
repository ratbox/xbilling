<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\actions\site;

use app\models\Account;
use app\web\ModelUpdateAction;
use Yii;
use yii\db\ActiveRecord;
use yii\web\Response;

class PasswordAction extends ModelUpdateAction
{
	public $allowGuest = true;
	public $modelClass = Account::class;
	public $scenario = 'password';
	public $view = 'password';

	protected function findModel(): ?ActiveRecord
	{
		$token = Yii::$app->request->get('token');
		if (isset($token)) {
			$security = Yii::$app->security;
			$id = $security->extractData($token);
			if ($id !== false) {
				$account = Account::findIdentity($id);
				if (isset($account) && $security->validateData($token, $account->auth_key) !== false) {
					return $account;
				}
			}
		}
		return null;
	}

	protected function afterSave(ActiveRecord $account): ?Response
	{
		$account->login();
		return $this->controller->goHome();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
