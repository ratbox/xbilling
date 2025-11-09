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
use yii\helpers\Console;
use yii\console\Controller;

class CryptoController extends Controller
{
	public function actionGenerateRandomString(int $length = 32)
	{
		$string = Yii::$app->security->generateRandomString($length);

		Console::output($string);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
