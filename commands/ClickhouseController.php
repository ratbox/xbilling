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

class ClickhouseController extends Controller
{
	private const DUMP_PATH = '@app/schema/clickhouse.sql';
	private const DUMP_TABLES = [
		'antifraud_record',
		'event',
		'push_notification',
		'push_subscription',
	];

	public function actionDump(string $path = self::DUMP_PATH, array $tables = self::DUMP_TABLES): void
	{
		$dump = ['-- Dump created ' . date('r')];
		$clickhouse = Yii::$app->clickhouse;
		foreach ($tables as $table) {
			$sql = $clickhouse->createCommand("SHOW CREATE TABLE $table")->queryScalar();
			$sql = preg_replace('/^CREATE TABLE [^.]+\./', 'CREATE TABLE ', $sql);
			$dump[] = $sql;
		}
		$dump = implode("\n\n", $dump);
		$dump .= "\n";
		FileHelper::putContents($path, $dump);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
