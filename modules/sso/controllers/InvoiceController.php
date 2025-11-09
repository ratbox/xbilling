<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\sso\controllers;

use app\models\Account;
use app\models\Invoice;
use Yii;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;

// TODO: rest\ActiveController + password-based authenticator behavior
class InvoiceController extends Controller
{
	public function behaviors(): array
	{
		return [
			'verbs' => [
				'class' => 'yii\filters\VerbFilter',
				'actions' => [
					'index' => ['get'],
					'create' => ['post'],
					'find' => ['get'],
					'close' => ['post'],
				],
			],
		];
	}

	// TODO: rest\IndexAction
	public function actionIndex(string $id = null)
	{
		$invoices = Invoice::find()
			->asArray()
			->select([
				'created_at',
				'updated_at',
				'paid',
				'invoice_id',
				'account_id',
				'months',
				'comsign_plan',
				'comsign_extra_limit',
				'amount' => 'comsign_amount',
			])
			->where(['>', 'comsign_amount', '0']);
		if (isset($id)) {
			$invoices->andWhere(['account_id' => $id]);
		}
		return $invoices->all();
	}

	// TODO: rest\ViewAction
	public function actionFind(string $id)
	{
		$invoice = Invoice::findOne($id);
		if (!isset($invoice)) {
			throw new NotFoundHttpException;
		}
		return $invoice;
	}

	// TODO: rest\CreateAction
	public function actionCreate(string $id)
	{
		$account = Account::findIdentity($id);
		if (!isset($account)) {
			throw new NotFoundHttpException($id);
		}
		$invoice = $account->invoice;
		$invoice->scenario = 'create';
		if (!$invoice->load(Yii::$app->request->post(), '')) {
			throw new BadRequestHttpException;
		}
		if (!$invoice->validate()) {
			throw new BadRequestHttpException;
		}
		$invoice->calculateAmount();
		return $invoice;
	}

	public function actionClose(string $id)
	{
		$invoice = Invoice::findOne($id);
		if (!isset($invoice)) {
			throw new NotFoundHttpException;
		}
		$invoice->scenario = 'comsign_close';
		$invoice->close();
		return $invoice;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
