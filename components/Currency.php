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

use Throwable;
use Yii;
use yii\base\Component;

class Currency extends Component
{
	private const PRICES_REDIS_KEY = 'currency_prices';

	public $binanceTickers = [];
	public $coinMarketCapTickers = [];

	public function getTickers(): array
	{
		return array_merge($this->binanceTickers, array_keys($this->coinMarketCapTickers));
	}

	public function getBinancePrices(array $tickers, bool $increase = true): array
	{
		if (empty($tickers)) {
			return [];
		}
		$symbols = array_map(fn($ticker) => $ticker . 'USDT', $tickers);
		$symbols = Yii::$app->binance->last24hr($symbols);
		$prices = [];
		foreach ($symbols as $symbol) {
			$ticker = preg_replace('{^(.*)USDT$}i', '$1', $symbol['symbol']);
			$ticker = strtoupper($ticker);
			$price = (string)$symbol['lowPrice'];
			$price = $this->updatePrice($ticker, $price, $increase);
			$prices[$ticker] = $price;
		}
		return $prices;
	}

	public function getCoinMarketCapPrices(array $tickers, bool $increase = true): array
	{
		$prices = [];
		foreach ($tickers as $ticker => $type) {
			//$price = Yii::$app->coinmarketcap->convert($ticker, 1);
			// Clamp stablecoin price to 1 USD
			if ($type === 'stablecoin' /*&& bccomp($price, '1', 8) >= 0*/) {
				$price = '1';
			} else {
				$price = Yii::$app->coinmarketcap->convert($ticker, 1);
			}
			$price = $this->updatePrice($ticker, $price, $increase);
			$prices[$ticker] = $price;
		}
		return $prices;
	}

	private function updatePrice(string $ticker, string $newPrice, bool $increase = true): string
	{
		$oldPrice = $this->getCachedPrice($ticker);
		// Add 1% cashout fee
		$newPrice = bcdiv($newPrice, '1.01', 8);
		// Decide what to do if the price has increased
		if (isset($oldPrice) && bccomp($oldPrice, $newPrice, 8) < 0) {
			if ($increase) {
				// Increase the effective price asymptotically
				$newPrice = bcadd($newPrice, $oldPrice, 8);
				$newPrice = bcdiv($newPrice, '2', 8);
			} else {
				$newPrice = $oldPrice;  // do not increase price
			}
		}
		return $newPrice;
	}

	public function getActualPrices(bool $increase = true): array
	{
		$prices = [];
		$prices += $this->getBinancePrices($this->binanceTickers, $increase);
		$prices += $this->getCoinMarketCapPrices($this->coinMarketCapTickers, $increase);
		return $prices;
	}

	public function getCachedPrices(): array
	{
		return Yii::$app->redis->asHash('hgetall', self::PRICES_REDIS_KEY);
	}

	public function cachePrices(bool $increase = true): array
	{
		$prices = $this->getActualPrices($increase);
		foreach ($prices as $ticker => $price) {
			$this->setCachedPrice($ticker, $price);
		}
		return $prices;
	}

	public function getPrice(string $ticker): ?string
	{
		try {
			return $this->getActualPrice($ticker);
		} catch (Throwable $e) {
			return $this->getCachedPrice($ticker);
		}
	}

	public function getActualPrice(string $ticker): string
	{
		if (isset(self::BINANCE_TICKERS[$ticker])) {
			return Yii::$app->binance->last24hr($ticker . 'USDT')['lowPrice'];
		} else {
			return Yii::$app->coinmarketcap->convert($ticker, 1);
		}
	}

	public function getCachedPrice(string $ticker): ?string
	{
		return Yii::$app->redis->hget(self::PRICES_REDIS_KEY, $ticker);
	}

	public function setCachedPrice(string $ticker, string $price): void
	{
		Yii::$app->redis->hset(self::PRICES_REDIS_KEY, $ticker, $price);
	}

	public function clearCachedPrices(): void
	{
		Yii::$app->redis->del(self::PRICES_REDIS_KEY);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
