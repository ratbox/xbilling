<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\models;

use Yii;
use yii\base\Model;

class LoginForm extends Model
{
	public $id;
	public $password;

	private $account;

	public function rules(): array
	{
		return [
			['id', 'string'],
			['id', 'required'],
			['password', 'string'],
			['password', 'required'],
			['id', 'verifyCredentials'],
		];
	}

	public function attributeLabels(): array
	{
		return [
			'id' => Yii::t('login', 'E-mail or account ID'),
			'password' => Yii::t('login', 'Password'),
		];
	}

	public function verifyCredentials($attribute, $params): void
	{
		$account = Account::findIdentity($this->$attribute);
		if (!isset($account)) {
			$this->addError($attribute, Yii::t('login', 'Incorrect login or password.'));
			$this->addError('password', Yii::t('login', 'Incorrect login or password.'));
		} elseif ($account->password_digest === '') {
			$this->addError('password', Yii::t('login', 'Password authentication has been disabled.'));
		} elseif (!password_verify($this->password, $account->password_digest)) {
			$this->addError($attribute, Yii::t('login', 'Incorrect login or password.'));
			$this->addError('password', Yii::t('login', 'Incorrect login or password.'));
		} elseif (!$account->active) {
			$this->addError($attribute, Yii::t('login', 'This account has been suspended.'));
		}
		// TODO: consider using Account with refreshInternal() instead of LoginForm
		$this->account = $account;
	}

	public function login(): bool
	{
		return isset($this->account) && $this->account->login();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
