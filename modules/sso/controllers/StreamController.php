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
use app\models\Stream;
use yii\web\NotFoundHttpException;

class StreamController extends Controller
{
	public function actions(): array
	{
		return [
			'file' => 'app\actions\stream\FileAction',
			'script' => 'app\actions\stream\ScriptAction',
		];
	}

	public function behaviors(): array
	{
		return [
			'verbs' => [
				'class' => 'yii\filters\VerbFilter',
				'actions' => [
					'index' => ['get'],
				],
			],
		];
	}

	public function actionIndex(string $id)
	{
		$account = Account::findIdentity($id);

		if (!$account) {
			throw new NotFoundHttpException;
		}

		return Stream::map(['account_id' => $account->account_id]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
