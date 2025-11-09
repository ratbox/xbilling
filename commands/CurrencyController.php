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

use Yii;
use yii\console\Controller;
use yii\console\widgets\Table;
use yii\helpers\Console;

class CurrencyController extends Controller
{
	public function actionGetActualPrices()
	{
		echo self::asTable(Yii::$app->currency->actualPrices);
	}

	public function actionGetCachedPrices()
	{
		echo self::asTable(Yii::$app->currency->cachedPrices);
	}

	public function actionGetPrice(string $ticker)
	{
		$price = Yii::$app->currency->getPrice($ticker);

		if (isset($price)) {
			Console::output($price);
		}
	}

	public function actionGetActualPrice(string $ticker)
	{
		Console::output(Yii::$app->currency->getActualPrice($ticker));
	}

	public function actionGetCachedPrice(string $ticker)
	{
		$price = Yii::$app->currency->getCachedPrice($ticker);

		if (isset($price)) {
			Console::output($price);
		}
	}

	public function actionSetCachedPrice(string $ticker, string $price)
	{
		Yii::$app->currency->setCachedPrice($ticker, $price);
	}

	public function actionCachePrices(bool $increase = true)
	{
		echo self::asTable(Yii::$app->currency->cachePrices($increase));
	}

	public function actionConvert(string $ticker, string $amount)
	{
		$price = Yii::$app->currency->getPrice($ticker);

		if (isset($price)) {
			Console::output(bcdiv($amount, $price, 8));
		} else {
			Console::error("Error: no price for ticker {$ticker}.");
		}
	}

	public function actionClearCachedPrices()
	{
		Yii::$app->currency->clearCachedPrices();
	}

	private static function asTable(array $prices): string
	{
		$rows = [];

		foreach ($prices as $ticker => $price) {
			$rows[] = [$ticker, $price];
		}

		return Table::widget([
			'headers' => ['Ticker', 'Price, USD'],
			'rows' => $rows,
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
