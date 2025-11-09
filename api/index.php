<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

define('APP_ROOT', dirname(__DIR__));

require APP_ROOT . '/vendor/autoload.php';

(new Dotenv\Dotenv(APP_ROOT))->load();

define('YII_ENV', $_ENV['YII_ENV']);
define('YII_DEBUG', $_ENV['YII_ENV'] === 'dev');

require APP_ROOT . '/vendor/yiisoft/yii2/Yii.php';

$config = require APP_ROOT . '/config/api.php';

(new yii\web\Application($config))->run();

/*
 * vim: ts=4 sw=4 noet
 */
