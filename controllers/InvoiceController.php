<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\controllers;

use app\models\Account;
use app\models\Invoice;
use app\web\Controller;
use app\web\NotFoundHttpException;
use app\widgets\ui\ActiveForm;
use Yii;
use yii\base\UserException;
use yii\web\Response;

class InvoiceController extends Controller
{
	public function actions(): array
	{
		return [
			'index' => 'app\actions\invoice\IndexAction',
		];
	}

	public function behaviors(): array
	{
		return [
			'access' => [
				'class' => 'yii\filters\AccessControl',
				'rules' => [
					[
						'allow' => true,
						'actions' => ['index', 'adspect', 'comsign', 'pwa'],
						'verbs' => ['get'],
						'roles' => ['@'],
					],
					[
						'allow' => true,
						'actions' => ['invoice', 'checkout', 'payment-method'],
						'verbs' => ['get', 'post'],
						'roles' => ['@'],
					],
					[
						'allow' => true,
						'actions' => ['create', 'process', 'close'],
						'verbs' => ['post'],
						'roles' => ['@'],
					],
					[
						'allow' => true,
						'actions' => ['delete'],
						'verbs' => ['post', 'delete'],
						'roles' => ['@'],
					],
				],
			],
		];
	}

	public function actionCreate(string $id)
	{
		if (!Yii::$app->user->can('create invoice')) {
			throw new NotFoundHttpException;
		}
		$account = Account::findIdentity($id);
		if (!isset($account)) {
			throw new NotFoundHttpException;
		}
		$invoice = $account->invoice;
		if ($invoice->isNewRecord) {
			$invoice->save();
		}
		return $this->redirect(['invoice/invoice', 'id' => $invoice->invoice_id]);
	}

	public function actionInvoice(string $id = null)
	{
		$request = Yii::$app->request;
		$user = Yii::$app->user;
		$invoice = self::findInvoice($id);
		$invoice->scenario = 'create';
		if ($user->can('update invoice', ['model' => $invoice])) {
			if ($request->isPost) {
				$post = $request->post();
				$invoice->load($post);
				if ($request->isAjax) {
					Yii::$app->response->format = Response::FORMAT_JSON;
					return ActiveForm::validate($invoice);
				}
				$invoice->save();
			}
			if (!$invoice->hasPayment()) {
				if (!isset($invoice->plan) || ($invoice->isOwn() && !$user->can('purchase plan', ['plan' => $invoice->plan]))) {
					return $this->render('adspect', ['invoice' => $invoice]);
				}
				if (!isset($invoice->comsign_plan) && !isset($invoice->months) && !isset($post['comsign_plan'])) {
					return $this->render('comsign', ['invoice' => $invoice]);
				}
				if (!isset($invoice->months)) {
					return $this->render('checkout', ['invoice' => $invoice]);
				}
				if (!isset($invoice->payment_method)) {
					return $this->render('payment-method', ['invoice' => $invoice]);
				}
				if ($request->isPost) {
					$invoice->calculateAmount();
					return $this->redirect(['invoice/invoice', 'id' => $invoice->invoice_id]);
				}
			}
		}
		if ($request->isAjax) {
			Yii::$app->response->format = Response::FORMAT_JSON;
			return $invoice->toArray(['updated_at']);
		}
		return $this->render('invoice', ['invoice' => $invoice]);
	}

	public function actionXBilling(string $id = null)
	{
		$invoice = self::findInvoice($id);
		if (!Yii::$app->user->can('update invoice', ['model' => $invoice])) {
			return $this->redirect(['invoice/invoice', 'id' => $invoice->invoice_id]);
		}
		return $this->render('adspect', ['invoice' => $invoice]);
	}

	public function actionComsign(string $id = null)
	{
		$invoice = self::findInvoice($id);
		if (!Yii::$app->user->can('update invoice', ['model' => $invoice])) {
			return $this->redirect(['invoice/invoice', 'id' => $invoice->invoice_id]);
		}
		return $this->render('comsign', ['invoice' => $invoice]);
	}

	public function actionPwa(string $id = null)
	{
		$invoice = self::findInvoice($id);
		if (!Yii::$app->user->can('update invoice', ['model' => $invoice])) {
			return $this->redirect(['invoice/invoice', 'id' => $invoice->invoice_id]);
		}
		return $this->render('pwa', ['invoice' => $invoice]);
	}

	public function actionExtras(string $id = null)
	{
		$invoice = self::findInvoice($id);
		if (!Yii::$app->user->can('update invoice', ['model' => $invoice])) {
			return $this->redirect(['invoice/invoice', 'id' => $invoice->invoice_id]);
		}
		return $this->render('extras', ['invoice' => $invoice]);
	}

	public function actionCheckout(string $id = null)
	{
		$invoice = self::findInvoice($id);
		if (!Yii::$app->user->can('update invoice', ['model' => $invoice])) {
			return $this->redirect(['invoice/invoice', 'id' => $invoice->invoice_id]);
		}
		$invoice->scenario = 'create';
		if (!$invoice->hasPayment()) {
			$invoice->months = null;
			$invoice->save();
		}
		$request = Yii::$app->request;
		if ($request->isAjax) {
			if ($request->isPost) {
				$invoice->load($request->post());
				Yii::$app->response->format = Response::FORMAT_JSON;
				return ActiveForm::validate($invoice);
			}
			$queryParams = $request->get();
			unset($queryParams['_csrf']);
			$invoice->load($queryParams);
			$invoice->validate();
			return $this->renderPartial('_term', ['invoice' => $invoice]);
		}
		return $this->render('checkout', ['invoice' => $invoice]);
	}

	public function actionPaymentMethod(string $id = null)
	{
		$invoice = self::findInvoice($id);
		if (!Yii::$app->user->can('update invoice', ['model' => $invoice])) {
			return $this->redirect(['invoice/invoice', 'id' => $invoice->invoice_id]);
		}
		return $this->render('payment-method', ['invoice' => $invoice]);
	}

	public function actionProcess(string $id)
	{
		$invoice = Invoice::findOne($id);
		if (!isset($invoice) || !Yii::$app->user->can('close invoice', ['model' => $invoice])) {
			throw new NotFoundHttpException;
		}
		$request = Yii::$app->request;
		$invoice->scenario = 'create';
		$invoice->load($request->post());
		if ($invoice->validate()) {
			$invoice->save();
			try {
				$invoice->process();
			} catch (UserException $e) {
				// Ignore, it will be displayed in the invoice.
			}
		}
		return $this->redirect(['invoice/invoice', 'id' => $invoice->invoice_id]);
	}

	public function actionClose(string $id)
	{
		$invoice = Invoice::findOne($id);
		if (!isset($invoice) || !Yii::$app->user->can('close invoice', ['model' => $invoice])) {
			throw new NotFoundHttpException;
		}
		$request = Yii::$app->request;
		$invoice->scenario = 'create';
		$invoice->load($request->post());
		if ($invoice->validate()) {
			$invoice->close();
		}
		return $this->redirect(['invoice/invoice', 'id' => $invoice->invoice_id]);
	}

	public function actionDelete(string $id)
	{
		$invoice = Invoice::findOne($id);
		if (!isset($invoice) || !Yii::$app->user->can('delete invoice', ['model' => $invoice])) {
			throw new NotFoundHttpException;
		}
		$invoice->delete();
		return $this->redirect(['invoice/index', 'id' => $invoice->account_id]);
	}

	// TODO: actions/InvoiceAction for other actions to extend
	private static function findInvoice(?string $id): Invoice
	{
		$user = Yii::$app->user;
		if (!isset($id)) {
			return $user->identity->invoice;
		}
		$invoice = Invoice::findOne($id);
		if (!isset($invoice)) {
			throw new NotFoundHttpException;
		}
		if (!$user->can('view invoice', ['model' => $invoice])) {
			throw new NotFoundHttpException;
		}
		return $invoice;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
