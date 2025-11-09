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

class Tor extends Http
{
	public $torHost;
	public $torPort;

	public function init(): void
	{
		parent::init();
		$this->transport = 'yii\httpclient\CurlTransport';
		$this->requestConfig = [
			'options' => [
				CURLOPT_PROXYTYPE => CURLPROXY_SOCKS4A,
				CURLOPT_PROXY => $this->torHost,
				CURLOPT_PROXYPORT => $this->torPort,
			],
		];
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
