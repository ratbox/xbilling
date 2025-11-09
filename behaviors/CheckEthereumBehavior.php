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
use Yii;
use yii\base\Behavior;

class CheckEthereumBehavior extends Behavior
{
	public function checkEthereumPayment(string $txhash): void
	{
		$transaction = Yii::$app->etherscan->call('proxy', 'eth_getTransactionByHash', ['txhash' => $txhash]);
		if (!isset($transaction['blockNumber'])) {
			if ($this->owner->updated_at > strtotime('30 minutes ago')) {
				return;  // Ignore possible transaction history lags
			}
			throw new PaymentException('Transaction not found.');
		}
		$this->checkTimestamp($transaction);
		if ($this->isConfirmed($transaction)) {
			$this->checkTransaction($transaction);
		}
	}

	private function checkTimestamp(array $transaction): void
	{
		$block = Yii::$app->etherscan->call('proxy', 'eth_getBlockByNumber', [
			'tag' => $transaction['blockNumber'],
			'boolean' => 'false',
		]);
		$blockTimestamp = hexdec($block['timestamp']);
		$invoiceTimestamp = $this->owner->created_at;
		if ($blockTimestamp < $invoiceTimestamp) {
			throw new PaymentException('Transaction was sent before the invoice was created.');
		}
	}

	private function isConfirmed(array $transaction): bool
	{
		$blockNumber = hexdec($transaction['blockNumber']);
		$currentBlockNumber = Yii::$app->etherscan->call('proxy', 'eth_blockNumber');
		$currentBlockNumber = hexdec($currentBlockNumber);
		return $currentBlockNumber - $blockNumber >= 12;
	}

	private function checkTransaction(array $transaction): void
	{
		$invoice = $this->owner;
		$ourAddress = $invoice->getDetail('eth_address', $_ENV['ETH_WALLET']);
		if (!self::sameAddress($transaction['to'], $ourAddress)) {
			throw new PaymentException('Transaction address does not match.');
		}
		$received = self::getEthAmount($transaction);
		$invoice->setDetail('method_received', (string)$received);
		$amount = $invoice->details['eth_amount'];
		$invoice->payment_method = 'Ethereum';
		$invoice->receipt = (string)$received->mul($invoice->amount)
			->div($amount);
	}

	private static function sameAddress(string $address1, string $address2): bool
	{
		return strcasecmp($address1, $address2) === 0;
	}

	private static function getEthAmount(array $transaction): Number
	{
		$amount = $transaction['value'];
		$amount = hexdec($amount);
		return (new Number($amount, 4))
			->div('1' . str_repeat('0', 18));
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
