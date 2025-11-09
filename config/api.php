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
	'id' => 'adspect-api',
	'modules' => [
		'v1' => [
			'class' => 'app\modules\v1\Module',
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
					'class' => 'app\rest\UrlRule',
					'controller' => 'v1/account',
					'except' => ['delete'],
					'extraPatterns' => [
						'GET,POST,PUT {id}/ip-blacklist' => 'ip-blacklist',
						'GET,POST,PUT {id}/ip-whitelist' => 'ip-whitelist',
					],
				],
				[
					'pattern' => '/v1/account',
					'verb' => ['GET', 'PATCH', 'PUT'],
					'route' => 'v1/account/view',
					'defaults' => [
						'id' => 'self',
					],
				],
				'v1/accounts/<account_id:[^/]+>/teams' => 'v1/team/index',
				'v1/accounts/<account_id:[^/]+>/streams' => 'v1/stream/index',
				'v1/accounts/<account_id:[^/]+>/reports' => 'v1/report/index',
				'v1/accounts/<account_id:[^/]+>/invoices' => 'v1/invoice/index',
				[
					'class' => 'app\rest\UrlRule',
					'only' => ['index'],
					'controller' => 'v1/team',
				],
				'v1/teams/<team_id:[^/]+>/accounts' => 'v1/account/index',
				'v1/teams/<team_id:[^/]+>/streams' => 'v1/stream/index',
				[
					'class' => 'app\rest\UrlRule',
					'controller' => 'v1/stream',
					'extraPatterns' => [
						'GET {id}/file' => 'file',
						'GET {id}/script' => 'script',
						'GET,POST,PUT {id}/ip-blacklist' => 'ip-blacklist',
						'GET,POST,PUT {id}/ip-whitelist' => 'ip-whitelist',
					],
				],
				[
					'class' => 'app\rest\UrlRule',
					'controller' => 'v1/report',
					'extraPatterns' => [
						'GET funnel' => 'funnel',
						'GET log' => 'log',
					],
				],
				[
					'class' => 'app\rest\UrlRule',
					'controller' => 'v1/invoice',
					'extraPatterns' => [
						'GET {id}/checkout' => 'checkout',
					],
				],
				'v1/comsign/sign' => 'v1/comsign/sign',
				// TODO: special UrlRule
				'v1/collections' => 'v1/collection/index',
				'v1/collections/presets' => 'v1/collection/presets',
				'v1/collections/os' => 'v1/collection/os',
				'v1/collections/browsers' => 'v1/collection/browsers',
				'v1/collections/engines' => 'v1/collection/engines',
				'v1/collections/countries' => 'v1/collection/countries',
				'v1/collections/languages' => 'v1/collection/languages',
				'v1/collections/time-zones' => 'v1/collection/time-zones',
				'v1/collections/stream-modes' => 'v1/collection/stream-modes',
				'v1/collections/stream-actions' => 'v1/collection/stream-actions',
				'v1/collections/query-group-by' => 'v1/collection/query-group-by',
				'v1/collections/query-funnel-metrics' => 'v1/collection/query-funnel-metrics',
				'v1/collections/query-log-columns' => 'v1/collection/query-log-columns',
				'<url:(.*)>' => 'v1/default/catch-all',
			],
		],
	],
])->toArray();

/*
 * vim: ts=4 sw=4 noet
 */
