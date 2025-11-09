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
use yii\base\Action as YiiAction;
use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;
use yii\web\MethodNotAllowedHttpException;

abstract class Action extends YiiAction
{
	public $allowedMethods;
	public $allowGuest = false;
	public $actionPermission = null;

	public function init(): void
	{
		parent::init();
		if (empty($this->allowedMethods) || !ArrayHelper::isIndexed($this->allowedMethods)) {
			throw new InvalidConfigException('The "allowedMethods" property must be a non-empty indexed array.');
		}
		if (!is_bool($this->allowGuest)) {
			throw new InvalidConfigException('The "allowGuest" property must be a boolean.');
		}
		if (isset($this->actionPermission) && !is_string($this->actionPermission)) {
			throw new InvalidConfigException('The "actionPermission" property must be a string.');
		}
	}

	protected function beforeRun(): bool
	{
		if (!in_array(Yii::$app->request->method, $this->allowedMethods)) {
			Yii::$app->response->headers->set('Allow', implode(', ', $this->allowedMethods));
			throw new MethodNotAllowedHttpException;
		}
		$user = Yii::$app->user;
		if (!$this->allowGuest && $user->isGuest) {
			$user->loginRequired();
			return false;
		}
		if (isset($this->actionPermission) && !$user->can($this->actionPermission)) {
			throw new NotFoundHttpException;
		}
		return parent::beforeRun();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
