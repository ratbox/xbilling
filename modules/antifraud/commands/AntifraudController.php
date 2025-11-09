<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\antifraud\commands;

use app\modules\antifraud\models\AntifraudRecord;
use yii\console\Controller;
use yii\helpers\Console;

class AntifraudController extends Controller
{
	public function actionCountRelatedAccounts(string $id)
	{
		Console::output(AntifraudRecord::findRelated($id)->count());
	}

	public function actionRelatedAccounts(string $id)
	{
		$ids = [$id->account_id];

		for ($iterations = 0, $count = 0; $count < count($ids); ++$iterations) {
			$count = count($ids);
			$ids = AntifraudRecord::findRelated($ids)->column();
		}

		Console::output("Found {$count} account(s) in {$iterations} iterations:");

		foreach ($ids as $id) {
			Console::output($id);
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
