<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\components;

use yii\base\Exception;
use yii\base\InvalidConfigException;
use yii\httpclient\Client;

class JsonRpc extends Client
{
	public const VERSION = '2.0';

	public $username;
	public $password;

	public function init(): void
	{
		parent::init();
		$requestConfig = [
			'format' => self::FORMAT_JSON,
		];
		$username = $this->username;
		$password = $this->password;
		if (isset($username) && !is_string($username)) {
			throw new InvalidConfigException('The "username" property must be a string.');
		}
		if (isset($password) && !is_string($password)) {
			throw new InvalidConfigException('The "password" property must be a string.');
		}
		if (isset($username, $password)) {
			$requestConfig['options'] = [
				CURLOPT_USERPWD => "$username:$password",
			];
		}
		$this->transport = 'yii\httpclient\CurlTransport';
		$this->requestConfig = $requestConfig;
	}

	public function call(string $method, $params = null)
	{
		$data = [
			'jsonrpc' => static::VERSION,
			'id' => uniqid(),
			'method' => $method,
		];
		if (isset($params)) {
			$data['params'] = $params;
		}
		$request = $this->post('/', $data);
		$response = $request->send();
		if (!$response->isOk) {
			throw new Exception('HTTP error ' . $response->statusCode);
		}
		$data = $response->data;
		if (!isset($data['result'])) {
			$message = $data['error']['message'] ?? 'Unspecified JSON-RPC error.';
			$code = $data['error']['code'] ?? 0;
			throw new Exception($message, $code);
		}
		return $data['result'];
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
