<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

/* Figure out canonical parent domain */
$domain = $_SERVER['HTTP_HOST'] ?? $_ENV['FE_DOMAIN'];
$domain = explode('.', $domain);
if (count($domain) > 2) {
	array_shift($domain);
}
$tld = &$domain[count($domain) - 1];
if ($tld === 'net') {
	$tld = 'io';
}
$domain = implode('.', $domain);

return [
	'@bower' => '@vendor/bower-asset',
	'@npm' => '@vendor/npm-asset',
	'@facter' => '@app/collect',
	'@rpc' => "https://{$_ENV['BE_DOMAIN']}",
	'@clients' => "https://clients.$domain/",
	'@site' => "https://www.$domain/",
	'@docs' => 'https://docs.adspect.io/',
	'@support' => 'https://t.me/adspect',
	'@marketing' => 'https://t.me/adspect_marketing',
	'@comsign' => 'https://www.comsign.io/',
	'@comsign-support' => 'https://t.me/comsign_support',
];

/*
 * vim: ts=4 sw=4 noet
 */
