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

use Yii;
use yii\rest\ViewAction;

class InvoiceCheckoutAction extends ViewAction
{
	public $modelClass = 'app\models\Invoice';

	public function run($id)
	{
		$invoice = parent::run($id);
		$invoice->scenario = 'create';
		$invoice->load(Yii::$app->request->get());
		if (!$invoice->validate()) {
			return $invoice;
		}
		return $invoice->subtotals;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
