<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling cloud anti-fraud software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\metrics;

use yii\web\AssetBundle as YiiAssetBundle;

class AssetBundle extends YiiAssetBundle
{
	public $sourcePath = '@app/widgets/metrics/assets';
	public $css = [
		'styles/metrics.css',
	];
}

/*
 * vim: ts=4 sw=4 noet
 */
