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
use yii\web\ErrorHandler as YiiErrorHandler;
use yii\web\HttpException;

class ErrorHandler extends YiiErrorHandler
{
	public function handleException($exception): void
	{
		if (self::isCritical($exception)) {
			Yii::$app->telegram->createMessage()
				->beginTag('pre')
				->printf("⚠️ %s: %s: %s\n\n", gethostname(), get_class($exception), $exception->getMessage())
				->endTag('pre')
				->tag('pre', $exception->getTraceAsString())
				->enqueue();
		}

		parent::handleException($exception);
	}

	public static function isCritical($exception): bool
	{
		if ($exception instanceof HttpException) {
			$code = $exception->statusCode;
			return $code < 400 || $code >= 500;
		}

		return true;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
