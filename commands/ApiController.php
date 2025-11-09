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
use app\models\Account;
use yii\console\Controller;
use yii\console\ExitCode;
use yii\httpclient\Client;

class ApiController extends Controller
{
	public function actionIndex(string $id, string $method, string ...$args): int
	{
		$account = Account::findIdentity($id);
		if (!isset($account)) {
			Console::error("Account not found: $id");
			return ExitCode::DATAERR;
		}
		$method = strtoupper($method);
		$domain = $_ENV['API_DOMAIN'];
		$path = array_shift($args);
		$params = implode('&', $args);
		$url = "https://$domain/v1/$path?$params";

		$client = new Client([
			'formatters' => [
				Client::FORMAT_JSON => 'yii\httpclient\JsonFormatter',
			],
		]);
		$request = $client->createRequest()
			->setMethod($method)
			->setUrl($url)
			->setHeaders([
				'Authorization' => $account->authorization,
				'Content-Type' => 'application/json',
			]);
		if (in_array($method, ['POST', 'PUT', 'PATCH'])) {
			$content = Console::readInput('Data> ');
			$request->setContent($content);
		}

		$response = $request->send();
		Console::output($response->statusCode);
		$data = $response->data;
		if (is_array($data)) {
			Console::outputJson($data);
		} elseif (isset($data)) {
			Console::output($data);
		}
		return ExitCode::OK;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
