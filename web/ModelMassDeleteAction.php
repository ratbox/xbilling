<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\web;

use yii\db\ActiveRecord;

class ModelMassDeleteAction extends ModelMassAction
{
	public $allowedMethods = ['POST', 'DELETE'];

	protected function handleModel(ActiveRecord $model)
	{
		$model->delete();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
