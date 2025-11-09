<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\web;

use Yii;
use yii\web\NotFoundHttpException as YiiNotFoundHttpException;

class NotFoundHttpException extends YiiNotFoundHttpException
{
	public function __construct($message = null, $code = 0, $previous = null)
	{
		$message ??= Yii::t('app', 'Page not found.');
		parent::__construct($message, $code, $previous);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
