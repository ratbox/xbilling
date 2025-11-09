<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\helpers;

use Yii;
use yii\console\Exception;
use yii\helpers\Console as YiiConsole;
use yii\helpers\Json;

class Console extends YiiConsole
{
	public static function readInput(string $prompt = ''): string
	{
		if (posix_isatty(STDIN)) {
			$input = '';
			for (;;) {
				$line = readline($prompt);
				if ($line === false) {
					break;
				}
				$input .= $line;
			}
			echo '<EOF>', PHP_EOL;
		} else {
			$input = stream_get_contents(STDIN);
			if (!is_string($input)) {
				throw new Exception('Error reading stdin');
			}
		}
		return $input;
	}

	public static function outputf(string $format, ...$args): void
	{
		Console::output(sprintf($format, ...$args));
	}

	public static function errorf(string $format, ...$args): void
	{
		Console::error(sprintf($format, ...$args));
	}

	public static function outputJson($data, bool $encode = true): void
	{
		$jq = `which jq`;
		if (isset($jq)) {
			if ($encode) {
				$data = Json::encode($data);
			}
			Yii::$app->system->command(trim($jq), '--sort-keys')
				->writeInput($data)
				->execute();
		} else {
			Console::output(Json::encode($data, JSON_PRETTY_PRINT));
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
