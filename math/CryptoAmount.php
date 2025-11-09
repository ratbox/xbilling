<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\math;

use Yii;

class CryptoAmount extends Number
{
	public function __construct($amount, int $decimals, string $ticker)
	{
		static $prices = null;
		$prices ??= Yii::$app->currency->cachePrices(false);
		parent::__construct($amount, 8);
		$this->div($prices[$ticker]);
		$this->round($decimals);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
