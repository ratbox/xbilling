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

use Yii;
use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;
use yii\rest\ViewAction;

class IPASNListAction extends ViewAction
{
	public $keyPrefix;

	public function init(): void
	{
		parent::init();
		if (!is_string($this->keyPrefix) && !ArrayHelper::isIndexed($this->keyPrefix)) {
			throw new InvalidConfigException('The "keyPrefix" property must be a string or an indexed array.');
		}
	}

	public function run($id)
	{
		$model = parent::run($id);
		$ipsl = $model->getIPSL($this->keyPrefix);
		$request = Yii::$app->request;
		switch ($request->method) {
		case 'GET':
			$ipsl->load();
			return $ipsl->toArray();
		case 'POST':
			$ipsl->store($request->bodyParams);
			break;
		case 'PUT':
			$ipsl->delete();
			$ipsl->store($request->bodyParams);
			break;
		// TODO: DELETE for deleting/yanking out ranges
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
