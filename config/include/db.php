<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

$buildDsn = function (string $hostKey, string $socketKey) {
	$database = $_ENV['MYSQL_DATABASE'];
	if ($_ENV[$socketKey]) {
		$socket = $_ENV[$socketKey];
		$dsn = "mysql:unix_socket={$socket};dbname={$database}";
	} else {
		$host = $_ENV[$hostKey];
		$dsn = "mysql:host={$host};dbname={$database}";
	}
	return $dsn;
};

return [
	'class' => 'yii\db\Connection',
	'charset' => 'utf8mb4',
	'enableSchemaCache' => true,
	'schemaCache' => 'cache',
	'schemaCacheDuration' => 86400,
	/*
	 * Master configuration.
	 */
	'dsn' => $buildDsn('MYSQL_MASTER_HOST', 'MYSQL_MASTER_SOCKET'),
	'username' => $_ENV['MYSQL_MASTER_USER'],
	'password' => $_ENV['MYSQL_MASTER_PASSWORD'],
	/*
	 * Slaves configuration.
	 */
	'slaveConfig' => [
		'username' => $_ENV['MYSQL_SLAVE_USER'],
		'password' => $_ENV['MYSQL_SLAVE_PASSWORD'],
		'attributes' => [
			PDO::ATTR_TIMEOUT => 10,
		],
	],
	'slaves' => [
		[
			'dsn' => $buildDsn('MYSQL_SLAVE_HOST', 'MYSQL_SLAVE_SOCKET'),
		],
	],
];

/*
 * vim: ts=4 sw=4 noet
 */
