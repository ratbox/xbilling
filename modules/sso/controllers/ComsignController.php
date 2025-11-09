<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\sso\controllers;

use app\models\Account;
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
					'verify' => ['get'],
				],
			],
		];
	}

	public function actionSign(string $aid)
	{
		$account = Account::findOne($aid);

		if (!$account) {
			throw new NotFoundHttpException('Account not found.');
		}

		Yii::$app->user->setIdentity($account);

		$query = Yii::$app->request->get();
		$query = Yii::$app->comsign->sign($query);

		return http_build_query($query);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
