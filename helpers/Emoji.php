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

class Emoji
{
	public static function flag(string $code): string
	{
		assert(strlen($code) === 2);
		$code = strtoupper($code);
		$flag = '';
		for ($i = 0; $i < 2; $i++) {
			$flag .= mb_chr(0x1f1e6 + ord($code[$i]) - ord('A'), 'UTF-8');
		}
		return $flag;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
