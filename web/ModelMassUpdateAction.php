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
use yii\base\InvalidConfigException;
use yii\db\ActiveRecord;

class ModelMassUpdateAction extends ModelMassAction
{
	public $allowedMethods = ['POST'];
	public $scenario;

	public function init(): void
	{
		parent::init();
		if (!is_string($this->scenario)) {
			throw new InvalidConfigException('The "scenario" property must be a string.');
		}
	}

	protected function handleModel(ActiveRecord $model)
	{
		$model->scenario = $this->scenario;
		if ($model->load(Yii::$app->request->post(), '')) {
			$model->save();
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
