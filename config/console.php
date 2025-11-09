<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

$common = require __DIR__ . '/include/common.php';

return $common->merge([
	'id' => 'adspect-cli',
	'controllerNamespace' => 'app\commands',
	'components' => [
		'errorHandler' => [
			'class' => 'app\console\ErrorHandler',
		],
		'urlManager' => [
			'enablePrettyUrl' => true,
			'showScriptName' => false,
			'enableStrictParsing' => false,
			'baseUrl' => '/',
			'scriptUrl' => '/index.php',
		],
	],
])->toArray();

/*
 * vim: ts=4 sw=4 noet
 */
