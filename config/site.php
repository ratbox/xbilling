<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

$web = require __DIR__ . '/include/web.php';

return $web->merge([
	'id' => 'adspect-site',
	'language' => 'en',
	'modules' => [
		'site' => [
			'class' => 'app\modules\site\Module',
		],
	],
	'components' => [
		'errorHandler' => [
			'errorAction' => 'site/default/error',
		],
		'urlManager' => [
			'enablePrettyUrl' => true,
			'showScriptName' => false,
			'enableStrictParsing' => true,
			'rules' => [
				'sitemap.xml' => 'site/default/sitemap',
				'<language:en|ru>/<section:.*>' => 'site/default/section',
				'<section:.*>' => 'site/default/index',
			],
		],
	],
	'on beforeAction' => function ($event) {
		Yii::$app->language = Yii::$app->request->cookies->getValue('language',
			Yii::$app->request->getPreferredLanguage(['en-US', 'ru-RU']));
	},
])->toArray();

/*
 * vim: ts=4 sw=4 noet
 */
