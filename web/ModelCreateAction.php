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

use app\db\ActiveRecord;

class ModelCreateAction extends ModelUpdateAction
{
	protected function findModel(): ?ActiveRecord
	{
		$modelClass = $this->modelClass;
		$model = new $modelClass;
		return $model;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
