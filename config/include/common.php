<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

use yii\helpers\ArrayHelper;

/*
 * Common configuration shared by all XBilling applications.
 * Application-specific configurations may either inherit or
 * override elements of this skeleton.
 */
$common = [
	'basePath' => realpath(__DIR__ . '/../..'),
	'language' => 'en-US',
	'sourceLanguage' => 'en-US',
	'timeZone' => 'UTC',
	'bootstrap' => ['log'],
	'aliases' => require __DIR__ . '/aliases.php',
	'modules' => [
		'billing' => [
			'class' => 'app\Module',
		],
	],
	'components' => [
		'assetManager' => [
			'appendTimestamp' => true,
			'hashCallback' => 'md5',
			'linkAssets' => true,
		],
		'authManager' => [
			'class' => 'app\rbac\AccessManager',
		],
		'binance' => [
			'class' => 'app\components\Binance',
		],
		'cache' => [
			'class' => 'yii\caching\FileCache',
		],
		'capitalist' => [
			'class' => 'app\components\Capitalist',
			'key' => $_ENV['CAPITALIST_SECRET_KEY'],
		],
		'clickhouse' => [
			'class' => 'app\clickhouse\Connection',
			'dsn' => $_ENV['CLICKHOUSE_HOSTNAME'],
			'database' => $_ENV['CLICKHOUSE_DATABASE'],
			'username' => $_ENV['CLICKHOUSE_USERNAME'],
			'password' => $_ENV['CLICKHOUSE_PASSWORD'],
			'enableSchemaCache' => true,
			'schemaCache' => 'cache',
			'schemaCacheDuration' => 86400,
		],
		'coinmarketcap' => [
			'class' => 'app\components\CoinMarketCap',
			'apiKey' => $_ENV['COINMARKETCAP_API_KEY'],
		],
		'comsign' => [
			'class' => 'app\components\Comsign',
			'signKey' => $_ENV['COMSIGN_KEY'],
			'accountId' => '11111111-1111-1111-1111-111111111111',
		],
		'currency' => [
			'class' => 'app\components\Currency',
			'binanceTickers' => ['ETH'],
			'coinMarketCapTickers' => [
				'USDT' => 'stablecoin',
				'USDC' => 'stablecoin',
			],
		],
		'db' => require __DIR__ . '/db.php',
		'etherscan' => [
			'class' => 'app\components\Etherscan',
			'apiKey' => 'VZK5H8K4RCX4ADF5VP8ER7Z5TX5MKQBDNE',
		],
		'formatter' => [
			'class' => 'app\components\Formatter',
			'dateFormat' => 'dd.MM.yyyy',
			'timeFormat' => 'HH:mm',
			'datetimeFormat' => 'dd.MM.yyyy HH:mm',
			'currencyCode' => 'USD',
			'numberFormatterOptions' => [
				NumberFormatter::MIN_FRACTION_DIGITS => 0,
				NumberFormatter::MAX_FRACTION_DIGITS => 2,
			],
		],
		'geoip2' => [
			'class' => 'app\components\GeoIP2',
			'directory' => $_ENV['GEOIP2_DIR'],
		],
		'http' => [
			'class' => 'app\components\Http',
		],
		'i18n' => [
			'translations' => [
				'*' => [
					'class' => 'yii\i18n\PhpMessageSource',
				],
			],
		],
		'log' => [
			'traceLevel' => YII_DEBUG ? 3 : 0,
			'targets' => [
				[
					'class' => 'yii\log\SyslogTarget',
					'levels' => ['warning', 'error'],
					'identity' => 'adspect',
					'logVars' => [],
				],
			],
		],
		'mailer' => [
			'class' => 'app\components\Mailer',
			'from' => [
				$_ENV['MAIL_FROM'] => 'XBilling',
			],
			'useFileTransport' => false,
			'transport' => [
				'class' => 'Swift_SmtpTransport',
				'host' => $_ENV['SMTP_HOST'],
				'port' => $_ENV['SMTP_PORT'],
			],
		],
		'mutex' => [
			'class' => 'yii\mutex\FileMutex',
		],
		'php' => [
			'class' => 'app\components\Php',
		],
		'postback' => [
			'class' => 'app\components\Postback',
		],
		'redis' => require __DIR__ . '/redis.php',
		'security' => [
			'class' => 'app\components\Security',
		],
		'system' => [
			'class' => 'app\components\System',
		],
		'telegram' => [
			'class' => 'app\components\Telegram',
			'token' => $_ENV['TELEGRAM_BOT'],
			'chats' => [
				'adspect' => $_ENV['TELEGRAM_CHAT'],
				'comsign' => $_ENV['TELEGRAM_COMSIGN_CHAT'],
			],
			'defaultChat' => 'adspect',
		],
		'tor' => [
			'class' => 'app\components\Tor',
			'torHost' => $_ENV['TOR_HOST'],
			'torPort' => $_ENV['TOR_PORT'],
		],
		'tronscan' => [
			'class' => 'app\components\Tronscan',
		],
		'user' => [
			'class' => 'app\web\User',
			'identityClass' => 'app\models\Account',
			'enableSession' => false,
			'enableAutoLogin' => false,
		],
/*
		'wasabi' => [
			'class' => 'app\components\Wasabi',
			'baseUrl' => $_ENV['WASABI_URL'],
			'username' => $_ENV['WASABI_USERNAME'],
			'password' => $_ENV['WASABI_PASSWORD'],
			'wallet' => 'Wallet0',
		],
*/
		'zabbix' => [
			'class' => 'app\components\Zabbix',
			'configPath' => '/etc/zabbix/zabbix_agent2.conf',
		],
	],
];

return new class($common) {
	private $config;

	public function __construct(array $config)
	{
		$this->config = $config;
	}

	public function merge(array $config)
	{
		$this->config = ArrayHelper::merge($this->config, $config);
		return $this;
	}

	public function toArray(): array
	{
		return $this->config;
	}
};

/*
 * vim: ts=4 sw=4 noet
 */
