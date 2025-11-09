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
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\Response;

// TODO: move to API module
class CapitalistController extends Controller
{
	public $enableCsrfValidation = false;

	public function behaviors(): array
	{
		return [
			'verbs' => [
				'class' => 'yii\filters\VerbFilter',
				'actions' => [
					'account-check' => ['post'],
					'success' => ['post'],
					'fail' => ['post'],
					'status' => ['post'],
					'interact' => ['post'],
				],
			],
		];
	}

	public function actionAccountCheck()
	{
		$request = Yii::$app->request;
		$response = Yii::$app->response;

		$response->format = Response::FORMAT_RAW;
		$response->statusCode = 404;

		$id = $request->post('account');
		$signature = $request->post('signature');

		if (!isset($id, $signature)) {
			return;
		}
		if (!Yii::$app->capitalist->verify([$id], $signature)) {
			return;
		}

		$account = Account::findIdentity($id);

		if (!$account) {
			return;
		}

		$response->format = Response::FORMAT_JSON;
		$response->statusCode = 200;

		return [
			'order_limits' => [
				['currency' => 'EUR', 'min' => 100],
				['currency' => 'USD', 'min' => 100],
			],
		];
	}

	public function actionSuccess()
	{
		return $this->actionStatus();
	}

	public function actionFail()
	{
		return $this->actionStatus();
	}

	public function actionStatus()
	{
		$id = $this->actionInteract();

		if (isset($id)) {
			return $this->redirect(['invoice/invoice', 'id' => $id]);
		}

		return $this->redirect(['invoice/index']);
	}

	public function actionInteract()
	{
		Yii::$app->response->format = Response::FORMAT_RAW;

		$data = Yii::$app->request->post();
		$signature = ArrayHelper::remove($data, 'sign');

		if (!is_string($signature) || !Yii::$app->capitalist->verify($data, $signature)) {
			Yii::error('Capitalist: missing or invalid signature');
			return null;
		}

		$id = ArrayHelper::getValue($data, 'client_id');

		if ($id) {
			/* Top-up from marketplace */
			$amount = ArrayHelper::getValue($data, 'payment_amount');

			if (!$amount) {
				Yii::error('Capitalist: missing payment_amount');
				return null;
			}

			$account = Account::findIdentity($id);

			if (!$account) {
				Yii::error("Capitalist: missing account {$id}");
				return null;
			}

			$account->balance = bcadd($account->balance, $amount, 2);
			$account->save();

			Yii::$app->telegram->createMessage()
				->printf('%s topped up by %s via Capitalist marketplace', $account->email, $amount)
				->enqueue();

			return null;

		} elseif ($id = ArrayHelper::getValue($data, 'order_number')) {
			/* Regular invoice payment */
			$invoice = Invoice::findOne($id);

			if (!$invoice) {
				Yii::error("Capitalist: missing invoice {$id}");
				return null;
			}
			if (!$invoice->paid) {
				$invoice->checkCapitalist();
			}

		} else {
			Yii::error('Capitalist: missing both client_id and order_number');
			return null;
		}

		return $invoice->invoice_id;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
