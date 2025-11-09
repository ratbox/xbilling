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

class TorController extends Controller
{
	public function actionTest(string $url = 'https://api.ipify.org/'): void
	{
		$response = Yii::$app->tor->get($url)->send();
		$content = trim($response->content);
		Console::output($content);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
