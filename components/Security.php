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

use yii\base\InvalidConfigException;
use yii\base\Security as YiiSecurity;
use yii\helpers\StringHelper;

class Security extends YiiSecurity
{
	public function extractData($data, $rawHash = false)
	{
		$test = @hash_hmac($this->macHash, '', '', $rawHash);
		if (!$test) {
			throw new InvalidConfigException('Failed to generate HMAC with hash algorithm: ' . $this->macHash);
		}
		$hashLength = StringHelper::byteLength($test);
		if (StringHelper::byteLength($data) >= $hashLength) {
			$pureData = StringHelper::byteSubstr($data, $hashLength, null);
			return $pureData;
		}
		return false;
	}

	public function generateRandomFilename(int $length = 10): string
	{
		return strtr($this->generateRandomString($length), '-', '@');
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
