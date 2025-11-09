<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\behaviors;

use Yii;
use yii\base\Behavior;
use yii\base\InvalidConfigException;

abstract class RedisObjectBehavior extends Behavior
{
	protected $keyPrefix;
	protected $timeToLive;

	abstract protected function getRedisKey(): string;
	abstract protected function saveInRedis(string $key, ?int $ttl): void;

	public function init(): void
	{
		parent::init();

		if (!is_string($this->keyPrefix) || strlen($this->keyPrefix) === 0) {
			throw new InvalidConfigException('The "keyPrefix" property must be a non-empty string.');
		}
	}

	public function refreshInRedis(bool $sync = false): void
	{
		$key = $this->redisKey;
		$ttl = $this->timeToLive;

		if ($sync || !Yii::$app->redis->expire($key, $ttl)) {
			$this->saveInRedis($key, $ttl);
		}
	}

	public function deleteFromRedis(): void
	{
		Yii::$app->redis->del($this->redisKey);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
