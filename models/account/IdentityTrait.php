<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\models\account;

use Yii;

trait IdentityTrait
{
	public static function findOne($condition): ?self
	{
		if ($condition === 'self') {
			$condition = Yii::$app->user->id;
		}
		return parent::findOne($condition);
	}

	public static function findIdentity($id): ?self
	{
		if (strpos($id, '@') !== false) {
			$id = ['email' => $id];
		} elseif (strlen($id) === 32) {
			$id = ['access_token' => $id];
		} elseif (is_numeric($id)) {
			$id = ['telegram_id' => $id];
		}
		return static::findOne($id);
	}

	public static function findIdentityByAccessToken($token, $type = null): ?self
	{
		return static::findOne(['access_token' => $token]);
	}

	public function getId(): string
	{
		return $this->account_id;
	}

	public function getRole(): string
	{
		return $this->role;
	}

	public function getAuthKey(): string
	{
		return $this->auth_key;
	}

	public function validateAuthKey($authKey): bool
	{
		return $this->auth_key === $authKey;
	}

	public function generateAuthKey(): void
	{
		$this->auth_key = Yii::$app->security->generateRandomString(32);
	}

	public function generateAccessToken(): void
	{
		$this->access_token = Yii::$app->security->generateRandomString(32);
	}

	public function login(): bool
	{
		return Yii::$app->user->login($this);
	}

	public function logoutAllSessions(): bool
	{
		$this->generateAuthKey();
		return $this->save();
	}

	public function can($permissionName, $params = []): bool
	{
		return Yii::$app->authManager->checkAccess($this->account_id, $permissionName, $params);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
