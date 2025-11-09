<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\commands;

use app\helpers\Console;
use app\models\Invoice;
use app\models\CryptoAddress;
use app\widgets\ui\TransactionHash;
use Yii;
use yii\base\UserException;
use yii\console\Controller;

class InvoiceController extends Controller
{
	public function actionDump(string $id): void
	{
		$invoice = Invoice::findOne($id);
		if (isset($invoice)) {
			Console::outputJson($invoice->toArray());
		}
	}

	public function actionClearTxnError(string $id): void
	{
		$invoice = Invoice::findOne($id);
		if (isset($invoice)) {
			$invoice->removeDetail('txn_error');
			$invoice->save();
		}
	}

	public function actionProcessPayment(): void
	{
		Yii::$app->db->transaction(function () {
			$invoice = Invoice::find()
				->where(['paid' => null])
				->andWhere(['not', ['txn_hash' => null]])
				->andWhere("NOT JSON_CONTAINS_PATH(details, 'one', '$.txn_error')")
				->andWhere(['<=', 'updated_at', strtotime('-5 minutes')])
				->orderBy(['updated_at' => SORT_DESC])
				->one();

			if (isset($invoice)) {
				try {
					$invoice->process();
					Console::outputf(
						'%s: %s: %s: %s',
						$invoice->invoice_id,
						$invoice->payment_method,
						$invoice->receipt,
						TransactionHash::explorerUrl($invoice->payment_method, $invoice->txn_hash)
					);
				} catch (UserException $e) {
					Console::errorf('%s: %s', $invoice->invoice_id, $e->getMessage());
				}
			}
		});
	}

	public function actionTestPayment(string $id, string $txhash, string $method = null): void
	{
		$invoice = Invoice::findOne($id);
		if (isset($invoice)) {
			$invoice->scenario = 'process';
			$invoice->txn_hash = $txhash;
			$invoice->payment_method = $method;
			$invoice->validate();
			if ($invoice->hasErrors()) {
				Console::outputJson($invoice->errors);
			} elseif (isset($invoice->receipt)) {
				Console::outputf('Valid %s payment: %s', $invoice->payment_method, $invoice->receipt);
				Console::output(TransactionHash::explorerUrl($invoice->payment_method, $invoice->txn_hash));
			} else {
				Console::output('Transaction has not been confirmed yet.');
			}
		}
	}

	// TODO: console/ActiveController?
	public function actionDelete(string $id): void
	{
		$invoice = Invoice::findOne($id);
		if (isset($invoice)) {
			$invoice->delete();
		}
	}

	public function actionDeleteUnpaid(string $before = '-1 week'): void
	{
		if (!is_numeric($before)) {
			$before = strtotime($before);
		}
		$rows = Invoice::deleteAll('paid IS NULL AND updated_at < :before', [
			':before' => $before,
		]);
		Console::output($rows . ' invoices deleted.');
	}

	public function actionDeleteStale($delete = false): void
	{
		$price = Yii::$app->currency->getPrice('BTC');
		$query = Invoice::find()
			->where(['<=', 'updated_at', strtotime('-1 hour')])
			->andWhere(['paid' => null])
			->andWhere(['>', "amount / CAST(JSON_EXTRACT(details, '$.btc_amount') AS decimal(16,8))", $price]);

		if ($delete) {
			$result = Invoice::deleteAll($query->where);
		} else {
			$result = $query->select(['invoice_id'])->column();
		}
		if ($result) {
			Console::output($result);
		}
	}

	public const MIN_BTC_CONFIRMATIONS = 3;

	public function actionCheckBitcoin(): void /* {{{ */
	{
		$unspent = Yii::$app->wasabi->listunspentcoins();
		$balances = [];

		foreach ($unspent as $coin) {
			if ($coin['confirmations'] >= self::MIN_BTC_CONFIRMATIONS) {
				$address = $coin['address'];
				$balances[$address] ??= '0';
				$balances[$address] = bcadd($balances[$address], (string)$coin['amount']);
			}
		}

		Yii::$app->db->transaction(function ($db) use ($balances) {
			$addresses = CryptoAddress::find()
				->where(['asset_type' => 'Bitcoin'])
				->andWhere(['not', ['invoice_id' => null]])
				->all();

			foreach ($addresses as $address) {
				if (array_key_exists($address, $balances)) {
					$received = bcsub($balances[$address], $address->balance);
					$received = bcdiv($amount, '100000000', 8); // SAT to BTC

					if (bccomp($received, '0', -1)) {
						// TODO: error! real balance is lower than expected
					}

					$address->invoice->closeBitcoin($received);
					$address->balance = $balances[$address];
					$address->invoice_id = null;
					$address->save();
				}
			}
		});
	}
	/* }}} */

	public function actionCheckCapitalist(string $id): void /* {{{ */
	{
		$invoice = Invoice::findOne($id);

		if ($invoice) {
			Console::output($invoice->capitalistState);
		}
	}
	/* }}} */
}

/*
 * vim: ts=4 sw=4 noet fdm=marker
 */
