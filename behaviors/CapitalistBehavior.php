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

use app\math\FiatAmount;
use Yii;
use yii\base\Behavior;
use yii\helpers\ArrayHelper;

class CapitalistBehavior extends Behavior
{
	public function getCapitalistSignature(): string
	{
		$invoice = $this->owner;
		return Yii::$app->capitalist->sign([
			'merchantid' => $_ENV['CAPITALIST_MERCHANT_ID'],
			'number' => $invoice->invoice_id,
			'amount' => $invoice->details['capitalist_amount'],
			'currency' => $invoice->details['capitalist_currency'],
			'description' => 'Payment',
			'opt_email' => $invoice->account->email,
			'opt_payway' => 'capitalist',
			'opt_pc' => $invoice->details['capitalist_currency'],
		]);
	}

	public function getCapitalistState(): ?array
	{
		$invoice = $this->owner;
		return Yii::$app->capitalist->checkState([
			'merchant_id' => $_ENV['CAPITALIST_MERCHANT_ID'],
			'order_number' => $invoice->invoice_id,
			'amount' => $invoice->details['capitalist_amount'],
			'currency' => $invoice->details['capitalist_currency'],
		]);
	}

	public function checkCapitalist(): void
	{
		$invoice = $this->owner;
		$state = $invoice->capitalistState;
		if (ArrayHelper::getValue($state, 'data.order.paid')) {
			$amount = $invoice->details['capitalist_amount'];
			$received = ArrayHelper::getValue($state, 'data.order.paid_amount', $amount);
			$invoice->receipt = (new FiatAmount($received))
				->div($amount)
				->mul($invoice->amount);
			$invoice->scenario = 'close';
			$invoice->close();
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
