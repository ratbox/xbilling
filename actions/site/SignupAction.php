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

use app\models\Account;
use app\models\LoginForm;
use app\web\ModelCreateAction;
use Yii;
use yii\db\ActiveRecord;
use yii\web\Cookie;
use yii\web\Response;

class SignupAction extends ModelCreateAction
{
	public $modelClass = Account::class;
	public $scenario = 'signup';
	public $view = 'login';

	protected function afterSave(ActiveRecord $account): ?Response
	{
		$account->login();
		$message = Yii::$app->telegram->createMessage()
			->printf('Sign-up: %s (%s)', $account->email, implode(', ', $account->tags))
			->enqueue();

		return $this->controller->goBack();
	}

	protected function render(ActiveRecord $model): string
	{
		Yii::$app->response->cookies->add(new Cookie([
			'name' => 'referrer_id',
			'value' => $referrer_id,
			'expire' => isset($referrer_id) ? strtotime('+1 day') : -1,
		]));

		return $this->controller->render($this->view, [
			'account' => $account,
			'loginForm' => new LoginForm, // TODO: get rid of this and call parent::render()
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
