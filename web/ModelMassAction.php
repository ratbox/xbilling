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

use Yii;

abstract class ModelMassAction extends ModelAction
{
	public function run(): void
	{
		$modelClass = $this->modelClass;
		$id = Yii::$app->request->post('id', []);
		$models = $modelClass::findAll($id);
		foreach ($models as $model) {
			if ($this->checkPermission($model)) {
				$this->handleModel($model);
			}
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
