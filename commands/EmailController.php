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

use app\helpers\Email;
use yii\helpers\Console;
use yii\console\Controller;

class EmailController extends Controller
{
	public function actionIsDisposable(string $email)
	{
		if (Email::isDisposable($email)) {
			Console::output($email . ' is disposable');
		}
	}

	public function actionIsSuspicious(string $email)
	{
		if (Email::isSuspicious($email)) {
			Console::output($email . ' is suspicious');
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
