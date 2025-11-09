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
	'id' => 'adspect-fe',
	'components' => [
		'cooldown' => 'app\components\Cooldown',
		'urlManager' => [
			'enablePrettyUrl' => true,
			'showScriptName' => false,
			'enableStrictParsing' => true,
			'rules' => [
				'/' => 'site/index',
				'/language' => 'site/language',
				'/login' => 'site/login',
				'/signup' => 'site/signup',
				'/recover' => 'site/recover',
				'/password' => 'site/password',
				'/logout' => 'site/logout',
				'/search' => 'site/search',

				'/reporting' => 'reporting/index',
				'/reporting/report' => 'reporting/report',
				'/reporting/chart' => 'reporting/chart',
				'/reporting/funnel' => 'reporting/funnel',
				'/reporting/log' => 'reporting/log',

				'/streams' => 'stream/index',
				'/stream/create' => 'stream/create',
				'/stream' => 'stream/update',
				'/stream/mass-update' => 'stream/mass-update',
				'/stream/copy' => 'stream/copy',
				'/stream/delete' => 'stream/delete',
				'/stream/mass-delete' => 'stream/mass-delete',
				'/stream/integration' => 'stream/integration',
				'/stream/file' => 'stream/file',
				'/stream/script' => 'stream/script',
				'/stream/no-action' => 'stream/no-action',

				'/safepages' => 'comsign/index',
				'/comsign' => 'comsign/index',

				'/invoices' => 'invoice/index',
				'/billing' => 'invoice/index',
				'/invoice/create' => 'invoice/create',
				'/invoice' => 'invoice/invoice',
				'/subscription' => 'invoice/invoice',
				'/renew' => 'invoice/invoice',
				'/plan' => 'invoice/adspect',
				'/upgrade' => 'invoice/adspect',
				'/comsign/plan' => 'invoice/comsign',
				'/comsign/upgrade' => 'invoice/comsign',
				'/extras' => 'invoice/extras',
				'/checkout' => 'invoice/checkout',
				'/invoice/payment-method' => 'invoice/payment-method',
				'/invoice/process' => 'invoice/process',
				'/invoice/close' => 'invoice/close',
				'/invoice/delete' => 'invoice/delete',

/*
				'/teams' => 'team/index',
				'/team/members' => 'team/members',
				'/team/create' => 'team/create',
				'/team' => 'team/update',
				'/team/copy' => 'team/copy',
				'/team/delete' => 'team/delete',
*/

				'/accounts' => 'account/index',
				'/account/create' => 'account/create',
				'/account' => 'account/update',
				'/account/reset-access-token' => 'account/reset-access-token',
				'/account/logout' => 'account/logout',

				'/bonuses' => 'bonuses/index',

				'/tools/decrypt' => 'tools/decrypt',
			],
		],
		'session' => [
			'name' => 'adspect-fe',
			'timeout' => 7 * 24 * 60 * 60,
		],
		'user' => [
			'loginUrl' => ['site/login'],
			'enableSession' => true,
			'absoluteAuthTimeout' => 7 * 24 * 60 * 60,
			'authTimeout' => 3 * 24 * 60 * 60,
		],
	],
	'on beforeAction' => function ($event) {
		/* Note: magic getter doesn't work here! */
		$account = Yii::$app->user->getIdentity();

		if ($account !== null) {
			Yii::$app->language = $account->language;
			Yii::$app->timeZone = $account->timezone;
		} else {
			Yii::$app->language = Yii::$app->request->cookies->getValue('language',
				Yii::$app->request->getPreferredLanguage(['en-US', 'ru-RU']));
		}
	},
])->toArray();

/*
 * vim: ts=4 sw=4 noet
 */
