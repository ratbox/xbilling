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

use app\helpers\FileHelper;
use Yii;
use yii\console\Controller;

class MysqlController extends Controller
{
	private const DUMP_PATH = '@app/schema/mysql.sql';

	public function actionDump(string $path = self::DUMP_PATH): void
	{
		$config = Yii::getAlias('@app/.my.master.cnf');
		$command = [
			'mysqldump',
			"--defaults-file=$config",
			'--no-tablespaces',
			'--no-data',
			'--set-gtid-purged=OFF',
			$_ENV['MYSQL_DATABASE'],
		];
		$dump = Yii::$app->system->command(...$command)
			->readOutput()
			->execute();

		FileHelper::putContents($path, $dump);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
