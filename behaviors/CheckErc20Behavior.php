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

class CheckErc20Behavior extends Behavior
{
	// Transfer(address,address,uint256)
	private const TRANSFER_TOPIC = '0xddf252ad1be2c89b69c2b068fc378daa952ba7f163c4a11628f55a4df523b3ef';

	// TODO: separate invoice columns: method_address, method_amount
	private const PAYMENT_METHODS = [
		// https://etherscan.io/token/0xdAC17F958D2ee523a2206206994597C13D831ec7
		'0xdac17f958d2ee523a2206206994597c13d831ec7' => ['USDT ERC-20', 6, 'usdt_erc20_address', 'usdt_amount'],
		// https://etherscan.io/token/0xa0b86991c6218b36c1d19d4a2e9eb0ce3606eb48
		'0xa0b86991c6218b36c1d19d4a2e9eb0ce3606eb48' => ['USDC ERC-20', 6, 'usdc_erc20_address', 'usdc_amount'],
	];

	public function checkErc20Payment(string $txhash): void
	{
		$transaction = Yii::$app->etherscan->call('proxy', 'eth_getTransactionReceipt', ['txhash' => $txhash]);
		if (!isset($transaction['blockNumber'])) {
			if ($this->owner->updated_at > strtotime('30 minutes ago')) {
				return;  // Ignore possible transaction history lags
			}
			throw new PaymentException('Transaction not found.');
		}
		if (empty($transaction['logs'])) {
			throw new PaymentException('Transaction is not a USDT or USDC transfer.');
		}
		$this->checkTimestamp($transaction);
		if ($this->isConfirmed($transaction)) {
			$transfers = $transaction['logs'];
			if (count($transfers) === 1) {
				$this->checkTransfer($transfers[0]);
			} else {
				$this->checkTransfers($transfers);
			}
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

	private function checkTransfer(array $transfer): void
	{
		$contractAddress = strtolower($transfer['address']);
		if ($transfer['topics'][0] !== self::TRANSFER_TOPIC || !isset(self::PAYMENT_METHODS[$contractAddress])) {
			throw new PaymentException('Transaction is not a USDT or USDC transfer.');
		}
		$paymentMethod = self::PAYMENT_METHODS[$contractAddress];
		[$paymentMethod, $decimals, $addressDetail, $amountDetail] = $paymentMethod;
		$invoice = $this->owner;
		$ourAddress = $invoice->getDetail($addressDetail, $_ENV['ETH_WALLET']);
		if (!self::sameAddress($transfer['topics'][2], $ourAddress)) {
			throw new PaymentException('Transaction address does not match.');
		}
		$received = self::extractAmountFromLog($transfer, $decimals);
		$invoice->setDetail('method_received', (string)$received);
		$amount = $invoice->details[$amountDetail];
		$invoice->payment_method = $paymentMethod;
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
		throw new PaymentException('Transaction is not a USDT or USDC transfer.');
	}

	private static function sameAddress(string $address1, string $address2): bool
	{
		$address1 = self::stripHexLeadingZeros($address1);
		$address2 = self::stripHexLeadingZeros($address2);
		return strcasecmp($address1, $address2) === 0;
	}

	private static function extractAmountFromLog(array $log, int $decimals): Number
	{
		$amount = $log['data'];
		$amount = self::stripHexLeadingZeros($amount);
		$amount = hexdec($amount);
		return (new Number($amount, 1))
			->div('1' . str_repeat('0', $decimals));
	}

	private static function stripHexLeadingZeros(string $value): string
	{
		return preg_replace('{^0x0+}', '0x', $value);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
