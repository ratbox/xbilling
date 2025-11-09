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
use app\components\JsonRpc;
use yii\console\Controller;

class JsonRpcController extends Controller
{
	public function actionCall(string $url, string $method, array $params = null): void
	{
		$jsonrpc = new JsonRpc;
		$jsonrpc->baseUrl = $url;
		$result = $jsonrpc->call($method, $params);
		Console::outputJson($result);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
