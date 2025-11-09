<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\v1\actions;

use app\models\Account;
use app\models\Invoice;
use app\rest\UpdateAction;
use yii\web\NotFoundHttpException;

class InvoiceCreateAction extends UpdateAction
{
	public function run($id = 'self'): Invoice
	{
		$invoice = parent::run($id);
		if (!$invoice->hasErrors()) {
			$invoice->calculateAmount(); // TODO: beforeClose / beforeCreate?
		}
		return $invoice;
	}

	public function findModel($id): Invoice
	{
		$account = Account::findOne($id);
		if (!isset($account)) {
			throw new NotFoundHttpException('Object not found: ' . $id);
		}
		return $account->invoice;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
