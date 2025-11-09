<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\actions\invoice;

use app\models\Account;
use app\models\datatables\Invoice;
use app\web\NotFoundHttpException;
use app\widgets\datatables\DataTableAction;
use Yii;
use yii\web\Response;

class IndexAction extends DataTableAction
{
	public $scenario = 'index';

	public function run(string $id = null)
	{
		if (Yii::$app->request->isAjax) {
			Yii::$app->response->format = Response::FORMAT_JSON;
			return parent::run();
		}
		$user = Yii::$app->user;
		if (isset($id) && $user->can('view others invoices')) {
			$account = Account::findIdentity($id);
			if (!isset($account)) {
				throw new NotFoundHttpException;
			}
		} else {
			$account = $user->identity;
		}
		return $this->controller->render('index', compact('account'));
	}

	// TODO: $account->getAllInvoices()
	protected function loadModels(): array
	{
		$user = Yii::$app->user;
		$invoices = Invoice::find();
		if ($user->can('view others invoices')) {
			$id = Yii::$app->request->get('id');
			if (isset($id)) {
				$invoices->where(['account_id' => $id]);
				if ($id !== $user->id && !$user->can('view all invoices') && $user->can('view comsign invoices')) {
					$invoices->andWhere(['>', 'comsign_amount', '0']);
				}
			} else {
				if (!$user->can('view all invoices') && $user->can('view comsign invoices')) {
					$whereForOthers = ['and',
						['paid' => null],
						['>', 'comsign_amount', '0'],
					];
				} else {
					$whereForOthers = ['paid' => null];
				}
				$invoices->where(['or',
					['account_id' => $user->id],
					$whereForOthers,
				]);
			}
		} else {
			$invoices->where(['account_id' => $user->id]);
		}
		$invoices->andWhere(['not', ['amount' => null]]);
		return $invoices->all();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
