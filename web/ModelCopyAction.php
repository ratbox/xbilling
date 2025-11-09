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

class ModelCopyAction extends ModelAction
{
	public $allowedMethods = ['POST', 'COPY'];
	public $scenario;
	public $viewRoute;

	public function init(): void
	{
		parent::init();
		if (!is_string($this->scenario)) {
			throw new InvalidConfigException('The "scenario" property must be a string.');
		}
		if (!is_string($this->viewRoute)) {
			throw new InvalidConfigException('The "viewRoute" property must be a string.');
		}
	}

	protected function handleModel(ActiveRecord $model)
	{
		$model->scenario = $this->scenario;
		$model = $model->copy();
		$model->save();
		if (!Yii::$app->request->isAjax) {
			return $this->controller->redirect([$this->viewRoute, 'id' => $model->primaryKey]);
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
