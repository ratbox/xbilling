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

class ReportingController extends Controller
{
	public $layout = '//wide';

	public function actions(): array
	{
		return [
			'index' => 'app\actions\reporting\IndexAction',
			'report' => 'app\actions\reporting\ReportAction',
			'chart' => 'app\actions\reporting\ChartAction',
			'funnel' => 'app\actions\reporting\FunnelAction',
			'log' => 'app\actions\reporting\LogAction',
		];
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
