<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\components;

use CoinMarketCap\Api;
use yii\base\Component;
use yii\helpers\ArrayHelper;

class CoinMarketCap extends Component
{
	public $apiKey;

	protected $api;

	public function init(): void
	{
		parent::init();
		$this->api = new Api($this->apiKey);
	}

	public function convert(string $ticker, $amount = 1): ?string
	{
		if (is_string($amount)) {
			$amount = (float)$amount;
		}
		if (is_float($amount)) {
			$amount = (int)round($amount);
		}
		$rate = $this->api->tools()->priceConversion([
			'amount' => $amount,
			'symbol' => $ticker,
		]);
		$rate = ArrayHelper::getValue($rate, 'data.quote.USD.price');
		return isset($rate) ? (string)$rate : null;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
