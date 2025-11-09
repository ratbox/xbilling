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

use yii\httpclient\Client;
use yii\httpclient\Exception;

class Http extends Client
{
	public function afterSend($request, $response): void
	{
		if (!$response->isOk) {
			throw new Exception("HTTP error {$response->statusCode}");
		}
		parent::afterSend($request, $response);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
