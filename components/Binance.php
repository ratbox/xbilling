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

use yii\base\UserException;
use yii\helpers\Json;
use yii\httpclient\Client;

/*
 * Simple client for Binance API.
 *
 * https://github.com/binance/binance-spot-api-docs/blob/master/rest-api.md
 */
class Binance extends Client
{
	public function init(): void
	{
		parent::init();
		$this->baseUrl = 'https://api.binance.com/';
		$this->on(self::EVENT_AFTER_SEND, function ($event) {
			$response = $event->response;
			if (!$response->isOk) {
				throw new UserException('HTTP error ' . $response->statusCode);
			}
			$data = $response->data;
			/*
			 * https://github.com/binance/binance-spot-api-docs/blob/master/rest-api.md#error-codes
			 * https://github.com/binance/binance-spot-api-docs/blob/master/errors.md
			 */
			if (isset($data['code'])) {
				throw new UserException($data['msg'] ?? 'Error message is missing.', $data['code']);
			}
		});
	}

	/*
	 * https://github.com/binance/binance-spot-api-docs/blob/master/rest-api.md#current-average-price
	 */
	public function avgPrice(string $symbol): string
	{
		return $this->get('/api/v3/avgPrice', compact('symbol'))
			->send()
			->data['price'];
	}

	/*
	 * https://github.com/binance/binance-spot-api-docs/blob/master/rest-api.md#symbol-price-ticker
	 */
	public function tickerPrice(array $symbols): array
	{
		$symbols = Json::encode($symbols);
		return $this->get('/api/v3/ticker/price', compact('symbols'))
			->send()
			->data;
	}

	/*
	 * https://binance-docs.github.io/apidocs/spot/en/#24hr-ticker-price-change-statistics
	 */
	public function last24hr($symbols): array
	{
		if (is_array($symbols)) {
			$params = ['symbols' => Json::encode($symbols)];
		} else {
			$params = ['symbol' => $symbols];
		}
		return $this->get('/api/v3/ticker/24hr', $params)
			->send()
			->data;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
