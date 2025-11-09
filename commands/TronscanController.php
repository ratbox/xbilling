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

class TronscanController extends Controller
{
	public function actionTransactionInfo(string $txhash): void
	{
		$transaction = Yii::$app->tronscan->call('transaction-info', ['hash' => $txhash]);
		Console::outputJson($transaction);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
