<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\commands;

use app\helpers\Console;
use app\models\Account;
use Yii;
use yii\console\Controller;
use yii\console\Exception;

class AccountController extends Controller
{
	public function actionRedisDump(string $id)
	{
		$json = Yii::$app->redis->get('account:' . $id);
		if (isset($json)) {
			Console::outputJson($json, false);
		}
	}

	public function actionRedisRefresh(...$ids)
	{
		$this->refreshInRedis(false, $ids);
	}

	public function actionRedisSync(...$ids)
	{
		$this->refreshInRedis(true, $ids);
	}

	private function refreshInRedis(bool $sync, array $ids)
	{
		$what = null;

		foreach ($ids as $i => $id) {
			switch ($id) {
			case 'all':
				$what = 'all';
				unset($ids[$i]);
				break;
			case 'active':
				if (empty($what)) {
					$what = 'active';
				} elseif ($what === 'inactive') {
					$what = 'all';
				}
				unset($ids[$i]);
				break;
			case 'inactive':
				if (empty($what)) {
					$what = 'inactive';
				} elseif ($what === 'active') {
					$what = 'all';
				}
				unset($ids[$i]);
				break;
			}
		}

		$accounts = Account::find();
		switch ($what) {
		case 'active':
			$accounts->where('expires >= UNIX_TIMESTAMP() OR expires IS NULL');
			break;
		case 'inactive':
			$accounts->where('expires < UNIX_TIMESTAMP()');
			break;
		}
		if ($what !== 'all') {
			$accounts->orWhere(['account_id' => $ids]);
		}
		$accountCount = $accounts->count();
		$streamCount = 0;

		foreach ($accounts->each() as $account) {
			$account->refreshInRedis($sync);
			$streamCount += $account->refreshStreamsInRedis($sync);
		}

		Console::outputf('Refreshed %d accounts and %d streams in Redis.', $accountCount, $streamCount);

		if ($what === 'active' && empty($ids)) {
			echo Yii::$app->zabbix->send('adspect.be.accounts', $accountCount);
			echo Yii::$app->zabbix->send('adspect.be.streams', $streamCount);
		}
	}

	public function actionSetPassword(string $id, string $password = null)
	{
		$account = self::find($id);
		if (isset($password)) {
			$account->setPassword($password);
		} else {
			$account->disablePassword();
		}
		$account->save();
	}

	public function actionLogout(...$ids)
	{
		$accounts = Account::findAll($ids);
		foreach ($accounts as $account) {
			$account->logoutAllSessions();
		}
	}

	public function actionLogoutAll()
	{
		$accounts = Account::find();
		foreach ($accounts->each() as $account) {
			$account->logoutAllSessions();
		}
	}

	public function actionFindByAuthKey(string $authKey)
	{
		$accessToken = strtok(base64_decode($authKey), ':');
		$account = Account::findIdentityByAccessToken($accessToken);
		if (isset($account)) {
			Console::outputJson($account->toArray());
		}
	}

	public function actionDelete(...$ids)
	{
		$accounts = Account::findAll($ids);
		foreach ($accounts as $account) {
			$account->delete();
		}
	}

	// TODO: ModelController
	private static function find(string $id): Account
	{
		$account = Account::findIdentity($id);
		if (!isset($account)) {
			throw new Exception('Account does not exist: ' . $id);
		}
		return $account;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
