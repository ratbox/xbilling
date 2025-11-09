<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\behaviors;

use app\math\Number;
use app\base\PaymentException;
use Throwable;
use Yii;
use yii\base\Behavior;

class CheckTrc20Behavior extends Behavior
{
	private const USDT_CONTRACT = 'TR7NHqjeKQxGTCi8q8ZY4pL8otSzgjLj6t';

	/*
	 * https://docs.tronscan.org/api-endpoints/transactions-and-transfers#get-transaction-detail-information-by-transaction-hash
	 */
	public function checkUsdtTrc20Payment(string $txhash): void
	{
		$transaction = Yii::$app->tronscan->call('transaction-info', ['hash' => $txhash]);
		if (!isset($transaction['confirmations'])) {
			if ($this->owner->updated_at > strtotime('30 minutes ago')) {
				return;  // Ignore possible transaction history lags
			}
			throw new PaymentException('Transaction not found.');
		}
		if (empty($transaction['trc20TransferInfo'])) {
			throw new PaymentException('Transaction is not a USDT transfer.');
		}
		$this->checkTimestamp($transaction);
		if ($transaction['confirmations'] >= 12) {
			$transfers = $transaction['trc20TransferInfo'];
			if (count($transfers) === 1) {
				$this->checkTransfer($transfers[0]);
			} else {
				$this->checkTransfers($transfers);
			}
		}
	}

	private function checkTimestamp(array $transaction): void
	{
		$transactionTimestamp = (int)($transaction['timestamp'] / 1000);
		$invoiceTimestamp = $this->owner->created_at;
		if ($transactionTimestamp < $invoiceTimestamp) {
			throw new PaymentException('Transaction was sent before the invoice was created.');
		}
	}

	private function checkTransfer(array $transfer): void
	{
		if ($transfer['contract_address'] !== self::USDT_CONTRACT) {
			throw new PaymentException('Transaction is not a USDT transfer.');
		}
		$invoice = $this->owner;
		$ourAddress = $invoice->getDetail('usdt_trc20_address', $_ENV['TRX_WALLET']);
		if ($transfer['to_address'] !== $ourAddress) {
			throw new PaymentException('Transaction address does not match.');
		}
		$received = (new Number($transfer['amount_str'], 1))
			->div('1' . str_repeat('0', $transfer['decimals']));
		$invoice->setDetail('method_received', (string)$received);
		$amount = $invoice->details['usdt_amount'];
		$invoice->receipt = (string)$received->mul($invoice->amount)
			->div($amount);
	}

	private function checkTransfers(array $transfers): void
	{
		foreach ($transfers as $transfer) {
			try {
				$this->checkTransfer($transfer);
				return;
			} catch (Throwable $e) {
				// Transfer does not match, ignore it.
			}
		}
		throw new PaymentException('Transaction is not a USDT transfer.');
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
