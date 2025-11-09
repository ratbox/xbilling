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

use Yii;
use yii\base\Component;
use yii\base\InvalidConfigException;

/*
 * Etherscan API: https://docs.etherscan.io/
 */
class Etherscan extends Component
{
	public $apiKey;

	public function init(): void
	{
		parent::init();
		if (!is_string($this->apiKey)) {
			throw new InvalidConfigException('The "apiKey" property must be a string.');
		}
	}

	public function call(string $module, string $action, array $params = [])
	{
		$params['chainid'] = 1;
		$params['apikey'] = $this->apiKey;
		$params['module'] = $module;
		$params['action'] = $action;
		$request = Yii::$app->http->get('https://api.etherscan.io/v2/api', $params);
		$response = $request->send();
		return $response->data['result'] ?? null;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
