<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\v1\actions\account;

use app\models\Account;
use yii\rest\ViewAction as YiiViewAction;
use yii\web\NotFoundHttpException;

class ViewAction extends YiiViewAction
{
	public function findModel($id): Account
	{
		$account = Account::findIdentity($id);
		if (!isset($account)) {
			throw new NotFoundHttpException('Object not found: ' . $id);
		}
		return $account;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
