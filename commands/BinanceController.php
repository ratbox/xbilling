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
use Yii;
use yii\console\Controller;

class BinanceController extends Controller
{
	public function actionAvgPrice(string $symbol): void
	{
		$avgPrice = Yii::$app->binance->avgPrice($symbol);
		Console::outputJson($avgPrice);
	}

	public function actionTickerPrice(...$symbols): void
	{
		$prices = Yii::$app->binance->tickerPrice($symbols);
		Console::outputJson($prices);
	}

	public function actionLast24hr(...$symbols): void
	{
		$prices = Yii::$app->binance->last24hr($symbols);
		Console::outputJson($prices);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
