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

use app\models\Account;
use app\rest\Controller;
use Yii;
use yii\web\NotFoundHttpException;

class ComsignController extends Controller
{
	public function behaviors(): array
	{
		return [
			'verbs' => [
				'class' => 'yii\filters\VerbFilter',
				'actions' => [
					'sign' => ['POST'],
				],
			],
		];
	}

	public function actionSign(string $aid): string
	{
		$account = Account::findOne($aid);
		if (!isset($account)) {
			throw new NotFoundHttpException('Object not found: ' . $aid);
		}
		$query = Yii::$app->request->get();
		$query = Yii::$app->comsign->sign($query);
		$query = http_build_query($query);
		return $query;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
