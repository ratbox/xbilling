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

/*
 * Tronscan API: https://docs.tronscan.org/
 */
class Tronscan extends Component
{
	public function call(string $endpoint, array $params = [])
	{
		$request = Yii::$app->http->get("https://apilist.tronscanapi.com/api/$endpoint", $params);
		$response = $request->send();
		return $response->data;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
