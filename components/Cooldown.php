<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\components;

use Yii;
use yii\base\Component;
use yii\base\InvalidConfigException;

class Cooldown extends Component
{
	public $keyPrefix = 'cooldown';

	public function init(): void
	{
		parent::init();
		if (!is_string($this->keyPrefix)) {
			throw new InvalidConfigException('The "keyPrefix" property must be a string.');
		}
	}

	public function getExpires(string $key): int
	{
		$expires1 = time() + (int)Yii::$app->redis->ttl($this->getRedisKey($key));
		$expires2 = Yii::$app->session->get($this->getSessionKey($key), 0);
		return max($expires1, $expires2);
	}

	public function setSeconds(string $key, int $seconds): int
	{
		Yii::$app->redis->setex($this->getRedisKey($key), $seconds, 1);
		$expires = time() + $seconds;
		Yii::$app->session->set($this->getSessionKey($key), $expires);
		return $expires;
	}

	private function getRedisKey(string $key): string
	{
		return Yii::$app->redis->buildKey($this->keyPrefix, $key, Yii::$app->request->userIP);
	}

	private function getSessionKey(string $key): string
	{
		return Yii::$app->redis->buildKey($this->keyPrefix, $key);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
