<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\actions\account;

use app\models\datatables\Account;
use app\widgets\datatables\DataTableAction;
use Yii;
use yii\web\Response;

class IndexAction extends DataTableAction
{
	public $actionPermission = 'view accounts';

	public function run()
	{
		if (Yii::$app->request->isAjax) {
			Yii::$app->response->format = Response::FORMAT_JSON;
			return parent::run();
		}

		$this->controller->layout = '//wide';
		return $this->controller->render('index');
	}

	protected function loadModels(): array
	{
		$accounts = Account::find();

		if (!Yii::$app->user->can('view system info')) {
			$accounts->where(['role' => ['client', 'comsign']]);
		}

		return $accounts->all();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
