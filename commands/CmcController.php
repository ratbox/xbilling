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
use yii\helpers\Console;

class CmcController extends Controller
{
	public function actionPrice(string $symbol, string $amount = '1')
	{
		$price = Yii::$app->coinmarketcap->convert($symbol, $amount);

		Console::output($price);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
