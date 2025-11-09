<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

use yii\web\Response;

$common = require __DIR__ . '/common.php';

/*
 * Common configuration for API applications.
 */
return $common->merge([
	'components' => [
		'request' => [
			'secureHeaders' => [],
			'secureProtocolHeaders' => [
				'X-Forwarded-Proto' => ['https'],
			],
			'enableCookieValidation' => false,
		],
		'response' => [
			'format' => Response::FORMAT_JSON,
			'on beforeSend' => function ($event) {
				$response = $event->sender;
				$data = $response->data;
				if (isset($data['type']) && class_exists($data['type'])) {
					unset($data['type']); /* hide exception class names */
					$response->data = $data;
				}
			},
		],
	],
]);

/*
 * vim: ts=4 sw=4 noet
 */
