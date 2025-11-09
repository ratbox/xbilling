<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

$config = [
	'class' => 'app\components\Redis',
	'hostname' => $_ENV['REDIS_MASTER_HOST'],
	'database' => (int)$_ENV['REDIS_DATABASE'],
	'password' => $_ENV['REDIS_MASTER_PASSWORD'],
	'timeToLive' => strtotime('2 weeks', 0),
];

if ($_ENV['REDIS_MASTER_SOCKET']) {
	$config['unixSocket'] = $_ENV['REDIS_MASTER_SOCKET'];
}

return $config;

/*
 * vim: ts=4 sw=4 noet
 */
