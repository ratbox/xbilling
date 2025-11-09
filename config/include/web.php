<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

$common = require __DIR__ . '/common.php';

/*
 * Common configuration for web applications.
 */
return $common->merge([
	'homeUrl' => '/',
	'params' => [
		'bsVersion' => '4.x',
		'bsDependencyEnabled' => true,
	],
	'components' => [
		'errorHandler' => [
			'class' => 'app\web\ErrorHandler',
			'errorAction' => 'site/error',
			'maxSourceLines' => 20,
		],
		'request' => [
			'secureHeaders' => [],
			'secureProtocolHeaders' => [
				'X-Forwarded-Proto' => ['https'],
			],
			'enableCookieValidation' => true,
			'cookieValidationKey' => $_ENV['COOKIE_KEY'],
			'parsers' => [
				'application/json' => 'yii\web\JsonParser',
			],
		],
	],
	'modules' => [
		'datecontrol' =>  [
			'class' => 'kartik\datecontrol\Module',
			'ajaxConversion' => true,
			'displaySettings' => [
				'date' => 'dd.MM.yyyy',
				'time' => 'HH:mm',
				'datetime' => 'dd.MM.yyyy HH:mm',
			],
			'saveSettings' => [
				'date' => 'php:U',
				'time' => 'php:U',
				'datetime' => 'php:U',
			],
			'displayTimezone' => 'UTC',
			'saveTimezone' => 'UTC',
			'autoWidget' => true,
			'widgetSettings' => [
				'datetime' => [
					'options' => [
						'class' => 'text-monospace',
						'placeholder' => Yii::t('formatter', 'Unlimited'),
					],
				],
			],
		],
	],
]);

/*
 * vim: ts=4 sw=4 noet
 */
