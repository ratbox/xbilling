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
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;

// TODO: rest\ActiveController + password-based authenticator behavior
class AccountController extends Controller
{
	public function behaviors(): array
	{
		return [
			'verbs' => [
				'class' => 'yii\filters\VerbFilter',
				'actions' => [
					'find' => ['get'],
					'find-by-access-token' => ['get'],
					'save' => ['post'],
				],
			],
		];
	}

	// TODO: rest\ViewAction
	public function actionFind(string $id)
	{
		$account = Account::findIdentity($id);

		if (!isset($account)) {
			throw new NotFoundHttpException;
		}

		return $account;
	}

	// TODO: base on rest\ViewAction
	public function actionFindByAccessToken(string $token)
	{
		$account = Account::findIdentityByAccessToken($token);

		if (!isset($account)) {
			throw new NotFoundHttpException;
		}

		return $account;
	}

	// TODO: rest\CreateAction / UpdateAction
	public function actionSave(string $id)
	{
		$account = Account::findIdentity($id);

		if (isset($account)) {
			$account->scenario = 'comsign_edit';
		} else {
			$account = new Account;
			$account->scenario = 'comsign_signup';
			$account->email = $id;
			$account->referrer_id = Yii::$app->user->id;
		}

		if (!$account->load(Yii::$app->request->post(), '')) {
			throw new BadRequestHttpException;
		}
		if (!$account->validate()) {
			throw new ServerErrorHttpException;
		}

		$account->scenario = Account::SCENARIO_DEFAULT;
		$account->save();

		return $account;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
