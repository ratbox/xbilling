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

use app\rest\UpdateAction;

class InvoiceCloseAction extends UpdateAction
{
	public $modelClass = 'app\models\Invoice';

	public function run($id)
	{
		$invoice = parent::run($id);
		// TODO: do this if current user is admin@comsign.io
		$invoice->scenario = 'comsign_close'; // TODO: beforeUpdate?
		$invoice->close(); // TODO: implicit?
		return $invoice;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
