<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\controllers;

use app\models\Account;
use app\models\LoginForm;
use app\web\Controller;
use app\widgets\ui\ActiveForm;
use Yii;
use yii\db\IntegrityException;
use yii\web\Controller as YiiController;
use yii\web\Cookie;
use yii\web\Response;

class SiteController extends Controller
{
	public function actions(): array
	{
		return [
			'error' => 'yii\web\ErrorAction',
			'language' => 'app\actions\site\LanguageAction',
			'logout' => 'app\actions\site\LogoutAction',
			'password' => 'app\actions\site\PasswordAction',
			'search' => 'app\actions\site\SearchAction',
		];
	}

	public function behaviors(): array
	{
		return [
			'access' => [
				'class' => 'yii\filters\AccessControl',
				'rules' => [
					[
						'allow' => true,
						'actions' => ['error'],
					],
					[
						'allow' => true,
						'actions' => ['index'],
						'verbs' => ['get'],
						'roles' => ['@'],
					],
					[
						'allow' => true,
						'actions' => ['language'],
						'verbs' => ['get', 'post'],
					],
					[
						'allow' => true,
						'actions' => ['login', 'signup', 'recover', 'password'],
						'verbs' => ['get', 'post'],
						'roles' => ['?'],
					],
					[
						'allow' => false,
						'actions' => ['login', 'signup', 'recover', 'password'],
						'roles' => ['@'],
						'denyCallback' => function ($rule, $action) {
							$action->controller->goBack();
						},
					],
					[
						'allow' => true,
						'actions' => ['search', 'logout'],
						'verbs' => ['get', 'post'],
						'roles' => ['@'],
					],
					[
						'allow' => false,
						'actions' => ['logout'],
						'roles' => ['?'],
						'denyCallback' => function ($rule, $action) {
							$action->controller->goBack();
						},
					],
				],
			],
		];
	}

	public function actionIndex()
	{
		$account = Yii::$app->user->identity;
		if ($account->expiresSoon() && !$account->getUnpaidInvoice()->exists()) {
			return $this->redirect(['invoice/invoice']);
		}
		return $this->redirect(['stream/index']);
	}

	public function actionLogin()
	{
		$loginForm = new LoginForm;
		$request = Yii::$app->request;
		if ($request->isPost && $loginForm->load($request->post())) {
			if ($request->isAjax) {
				Yii::$app->response->format = Response::FORMAT_JSON;
				return ActiveForm::validate($loginForm);
			}
			if ($loginForm->validate() && $loginForm->login()) {
				$account = Yii::$app->user->identity;
				if ($account->expiresSoon() && !$account->getUnpaidInvoice()->exists()) {
					return $this->redirect(['invoice/invoice']);
				}
				return $this->goBack();
			}
		}
		return YiiController::render('login', [
			'loginForm' => $loginForm,
			'account' => new Account,
		]);
	}

	// TODO: SiteSignupAction extends ModelCreateAction
	public function actionSignup(string $referrer_id = null)
	{
		$account = new Account;
		$account->scenario = 'signup';
		$request = Yii::$app->request;
		if ($request->isPost && $account->load($request->post())) {
			if ($request->isAjax) {
				Yii::$app->response->format = Response::FORMAT_JSON;
				return ActiveForm::validate($account);
			}
			// TODO: should be done by validator
			if (Account::find()->where(['account_id' => $referrer_id])->exists()) {
				$account->referrer_id = $referrer_id;
			}
			try {
				if ($account->save()) {
					$account->login();
					$message = Yii::$app->telegram->createMessage()
						->printf('Sign-up: %s (%s)', $account->email, implode(', ', $account->tags))
						->enqueue();
					return $this->goBack();
				}
			} catch (IntegrityException $e) {
				// Race condition--ignore, cannot be prevented.
			}
		}
		Yii::$app->response->cookies->add(new Cookie([
			'name' => 'referrer_id',
			'value' => $referrer_id,
			'expire' => isset($referrer_id) ? strtotime('+1 day') : -1,
		]));
		return YiiController::render('login', [
			'account' => $account,
			'loginForm' => new LoginForm,
		]);
	}

	public function actionRecover()
	{
		$account = new Account;
		$account->scenario = 'recover';
		$cooldown = Yii::$app->cooldown;
		$cooldownUntil = $cooldown->getExpires('recover');
		$request = Yii::$app->request;
		if ($request->isPost && $account->load($request->post())) {
			if ($request->isAjax) {
				Yii::$app->response->format = Response::FORMAT_JSON;
				return ActiveForm::validate($account);
			}
			if ($cooldownUntil <= time()) {
				/* Load auth_key for HMAC */
				$account = Account::findIdentity($account->email);
				if (isset($account)) {
					$account->composeMessage('recover', Yii::t('mail', 'XBilling Account Recovery'), [
						'account' => $account,
					])->send();
					$cooldownUntil = $cooldown->setSeconds('recover', 120);
				}
			}
		}
		return YiiController::render('recover', [
			'account' => $account,
			'cooldownUntil' => $cooldownUntil,
		]);
	}

	public function render($view, $params = []): string
	{
		return YiiController::render($view, $params);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
