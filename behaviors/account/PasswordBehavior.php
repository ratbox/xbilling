<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\behaviors\account;

use Yii;
use yii\base\Behavior;
use yii\db\ActiveRecord;
use yii\validators\StringValidator;

class PasswordBehavior extends Behavior
{
	public $new_password1;
	public $new_password2;
	public $current_password;

	public function events(): array
	{
		return [
			ActiveRecord::EVENT_BEFORE_INSERT => 'updatePasswordDigest',
			ActiveRecord::EVENT_BEFORE_UPDATE => 'updatePasswordDigest',
			ActiveRecord::EVENT_AFTER_INSERT => 'clearNewPassword',
			ActiveRecord::EVENT_AFTER_UPDATE => 'clearNewPassword',
		];
	}

	public function updatePasswordDigest(): void
	{
		$account = $this->owner;
		$password = $account->new_password1;
		if (isset($password)) {
			$account->setPassword($password);
		}
	}

	public function clearNewPassword(): void
	{
		$account = $this->owner;
		$account->new_password1 = null;
		$account->new_password2 = null;
		$account->current_password = null;
	}

	public function setPassword(string $password): void
	{
		$this->setPasswordDigest(password_hash($password, PASSWORD_ARGON2I));
	}

	public function disablePassword(): void
	{
		$this->setPasswordDigest('');
	}

	public function setPasswordDigest(string $digest): void
	{
		$account = $this->owner;
		$account->password_digest = $digest;
		$account->generateAuthKey();
	}

	public function verifyPassword(string $password): bool
	{
		return password_verify($password, $this->owner->password_digest);
	}

	public function validateNewPassword(string $attribute): void
	{
		$account = $this->owner;
		$password1 = $account->new_password1;
		$password2 = $account->new_password2;
		if ((isset($password1) || isset($password2)) && !isset($account->$attribute)) {
			$account->addError($attribute, Yii::t('account', 'Repeat the new password.'));
			return;
		}
		$stringValidator = new StringValidator(['min' => 8, 'max' => 128]);
		if (isset($password1, $password2)) {
			$stringValidator->validateAttribute($account, $attribute);
			if ($password1 !== $password2) {
				$account->addError($attribute, Yii::t('account', 'Passwords do not match.'));
				return;
			}
		}
	}

	public function validateCurrentPassword(string $attribute): void
	{
		$account = $this->owner;
		if (!Yii::$app->user->can('reset account password', ['model' => $account])) {
			$stringValidator = new StringValidator;
			if (isset($account->new_password1) || isset($account->new_password2)) {
				$currentPassword = $account->current_password;
				if (!$stringValidator->validate($currentPassword)) {
					$account->addError('current_password', Yii::t('account', 'Enter current password.'));
					return;
				}
				if (!$account->verifyPassword($currentPassword)) {
					$account->addError('current_password', Yii::t('account', 'Incorrect password.'));
					return;
				}
			}
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
