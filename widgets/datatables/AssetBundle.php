<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\datatables;

use yii\web\AssetBundle as YiiAssetBundle;

class AssetBundle extends YiiAssetBundle
{
	public $sourcePath = '@app';

	public $css = [
		'vendor/almasaeed2010/adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.css',
	];

	public $js = [
		'vendor/almasaeed2010/adminlte/plugins/datatables/jquery.dataTables.js',
		'vendor/almasaeed2010/adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.js',
		'widgets/datatables/assets/js/datatables.js',
	];

	public $depends = [
		'yii\bootstrap4\BootstrapAsset',
		'yii\web\JqueryAsset',
	];
}

/*
 * vim: ts=4 sw=4 noet
 */
