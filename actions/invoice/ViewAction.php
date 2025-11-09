<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\actions\invoice;

use app\models\Invoice;
use app\web\ModelAction;
use Yii;

abstract class InvoiceAction extends ModelAction
{
	public $modelClass = Invoice::class;
	public $modelPermission = 'view invoice';

	// TODO: findModel($id) + public $idParam = 'id'
	protected function findModel(): ?Invoice
	{
		if (!isset(Yii::$app->request->get('id'))) {
			return Yii::$app->user->identity->invoice;
		}
		return parent::findModel();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
