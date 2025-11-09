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

use yii\helpers\Url;
use yii\web\BadRequestHttpException;
use yii\web\Controller as YiiController;

class Controller extends YiiController
{
	public function beforeAction($action): bool
	{
		/*
		 * Handle CSRF token validation errors gracefully and redirect
		 * the user back to where they were instead of throwing 400.
		 * This issue happened with form validation after Cloudflare
		 * passthrough cookie expired.
		 */
		try {
			return parent::beforeAction($action);

		} catch (BadRequestHttpException $e) {
			$this->goHome();
			return false;
		}
	}

	public function render($view, $params = []): string
	{
		/*
		 * Always remember the current URL before rendering a page
		 * to ensure seamless navigation across login/logout, etc.
		 */
		Url::remember();
		return parent::render($view, $params);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
