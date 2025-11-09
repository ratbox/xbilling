<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\actions\site;

use app\web\Action;
use Yii;
use yii\web\Response;

class LogoutAction extends Action
{
	public $allowedMethods = ['POST'];
	public $allowGuest = false;

	public function run(): Response
	{
		/*
		 * The "false" argument preserves the existing session
		 * so that the session-stored previous URL is not lost.
		 */
		Yii::$app->user->logout(false);
		return $this->controller->goBack();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
