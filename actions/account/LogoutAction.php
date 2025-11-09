<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\actions\account;

use app\web\ModelAction;
use Yii;
use yii\db\ActiveRecord;

class LogoutAction extends ModelAction
{
	public $allowedMethods = ['POST'];
	public $modelClass = 'app\models\Account';
	public $modelPermission = 'update account password';

	protected function handleModel(ActiveRecord $account)
	{
		$account->logoutAllSessions();
		if (!Yii::$app->request->isAjax) {
			return $this->controller->goBack();
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
