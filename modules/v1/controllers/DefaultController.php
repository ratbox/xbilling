<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\v1\controllers;

use app\rest\Controller;
use yii\web\NotFoundHttpException;

class DefaultController extends Controller
{
	public function actionCatchAll()
	{
		throw new NotFoundHttpException('Route does not exist.');
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
