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

class Wasabi extends JsonRpc
{
	public const ERROR_NO_WALLET_LOADED = -32603;

	public $baseUrl;
	public $wallet;

	public function getstatus()
	{
		return parent::call('getstatus');
	}

	public function selectwallet(string $wallet)
	{
		return parent::call('selectwallet', [$wallet]);
	}

	public function getwalletinfo()
	{
		return $this->call('getwalletinfo');
	}

	public function listunspentcoins()
	{
		return $this->call('listunspentcoins');
	}

	public function getnewaddress(array $labels)
	{
		return $this->call('getnewaddress', $labels);
	}

	public function call(string $method, $params = null)
	{
		try {
			return parent::call($method, $params);
		} catch (Exception $e) {
			if ($e->getCode() === self::ERROR_NO_WALLET_LOADED) {
				$this->selectwallet($this->wallet);
			}
			throw $e;
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
