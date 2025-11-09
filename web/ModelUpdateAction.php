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

use app\widgets\ui\ActiveForm;
use Yii;
use yii\base\InvalidConfigException;
use yii\db\ActiveRecord;
use yii\web\Response;

class ModelUpdateAction extends ModelAction
{
	public $allowedMethods = ['GET', 'POST'];
	public $scenario;
	public $view;

	public function init(): void
	{
		parent::init();
		if (!is_string($this->scenario)) {
			throw new InvalidConfigException('The "scenario" property must be a string.');
		}
		if (!is_string($this->view)) {
			throw new InvalidConfigException('The "view" property must be a string.');
		}
	}

	protected function handleModel(ActiveRecord $model)
	{
		$model->scenario = $this->scenario;
		$request = Yii::$app->request;
		if ($request->isPost && $model->load($request->post())) {
			if ($request->isAjax) {
				Yii::$app->response->format = Response::FORMAT_JSON;
				return ActiveForm::validate($model);
			}
			if ($model->save()) {
				return $this->afterSave($model);
			}
		}
		return $this->render($model);
	}

	protected function afterSave(ActiveRecord $model): ?Response
	{
		if (Yii::$app->request->isAjax) {
			return null;
		}
		return $this->controller->goBack();
	}

	protected function render(ActiveRecord $model): string
	{
		return $this->controller->render($this->view, ['model' => $model]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
