<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\controllers;

use app\web\Controller;

class ComsignController extends Controller
{
	public function actions(): array
	{
		return [
			'index' => 'app\actions\comsign\IndexAction',
		];
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
