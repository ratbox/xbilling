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

use app\models\Invoice;
use app\rest\ReplaceAction;

class InvoiceReplaceAction extends ReplaceAction
{
	public function run($id): Invoice
	{
		$invoice = parent::run($id);
		if (!$invoice->hasErrors()) {
			$invoice->calculateAmount(); // TODO: beforeClose / beforeCreate?
		}
		return $invoice;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
