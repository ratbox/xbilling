<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

$api = require __DIR__ . '/include/api.php';

return $api->merge([
	'id' => 'adspect-sso',
	'modules' => [
		'sso' => [
			'class' => 'app\modules\sso\Module',
		],
	],
	'components' => [
		'request' => [
			'parsers' => [
				'application/json' => 'yii\web\JsonParser',
			],
		],
		'urlManager' => [
			'enablePrettyUrl' => true,
			'showScriptName' => false,
			'enableStrictParsing' => true,
			'rules' => [
				[
					'pattern' => '/account',
					'verb' => 'GET',
					'route' => 'sso/account/find',
				],
				[
					'pattern' => '/account',
					'verb' => 'POST',
					'route' => 'sso/account/save',
				],
				'/account-by-access-token' => 'sso/account/find-by-access-token',
				'/streams' => 'sso/stream/index',
				'/stream/file' => 'sso/stream/file',
				'/stream/script' => 'sso/stream/script',
				'/invoices' => 'sso/invoice/index',
				[
					'pattern' => '/invoice',
					'verb' => 'GET',
					'route' => 'sso/invoice/find',
				],
				[
					'pattern' => '/invoice',
					'verb' => 'POST',
					'route' => 'sso/invoice/create',
				],
				'/invoice/close' => 'sso/invoice/close',
				'/comsign/sign' => 'sso/comsign/sign',
			],
		],
	],
	'on beforeAction' => function ($event) {
		Yii::$app->language = Yii::$app->request->getPreferredLanguage(['en-US', 'ru-RU']);
	},
])->toArray();

/*
 * vim: ts=4 sw=4 noet
 */
