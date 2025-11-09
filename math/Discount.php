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

class Discount extends Number
{
	public function __construct($discount)
	{
		parent::__construct($discount, 2);
	}

	public function apply(Number $amount): Number
	{
		$factor = (new Number('1', 2))->sub($this);
		return $amount->mul($factor);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
