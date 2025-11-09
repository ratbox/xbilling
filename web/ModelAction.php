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

abstract class ModelAction extends Action
{
	public $defaultId = null;
	public $modelClass;
	public $modelPermission = null;

	abstract protected function handleModel(ActiveRecord $model);

	public function init(): void
	{
		parent::init();
		if (isset($this->defaultId) && !is_string($this->defaultId)) {
			throw new InvalidConfigException('The "defaultId" property must be a string.');
		}
		if (!is_string($this->modelClass) || !class_exists($this->modelClass)) {
			throw new InvalidConfigException('The "modelClass" property must be a fully qualified name of an existing class.');
		}
		if (!is_subclass_of($this->modelClass, ActiveRecord::class)) {
			throw new InvalidConfigException('The "modelClass" property must name a class that inherits from ActiveRecord.');
		}
		if (isset($this->modelPermission) && !is_string($this->modelPermission)) {
			throw new InvalidConfigException('The "modelPermission" property must be a string.');
		}
	}

	public function run()
	{
		$model = $this->findModel();
		if (!isset($model) || !$this->checkPermission($model)) {
			throw new NotFoundHttpException;
		}
		return $this->handleModel($model);
	}

	protected function findModel(): ?ActiveRecord
	{
		$id = Yii::$app->request->get('id', $this->defaultId);
		if (!isset($id)) {
			throw new NotFoundHttpException;
		}
		$modelClass = $this->modelClass;
		return $modelClass::findOne($id);
	}

	protected function checkPermission(ActiveRecord $model): bool
	{
		if (!isset($this->modelPermission)) {
			return true;
		}
		return Yii::$app->user->can($this->modelPermission, ['model' => $model]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
