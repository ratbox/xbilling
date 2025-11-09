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
use yii\helpers\Url as YiiUrl;

class Url extends YiiUrl
{
	public static function to($url = '', $scheme = false)
	{
		if (isset($url[0][0]) && is_string($url[0]) && $url[0][0] === '@') {
			$query = $url;
			$url = array_shift($query);
			$url = Yii::getAlias($url);
			$query = http_build_query($query);
			if ($query !== '') {
				$url .= '?' . $query;
			}
			return static::ensureScheme($url, $scheme);
		}
		return parent::to($url, $scheme);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
