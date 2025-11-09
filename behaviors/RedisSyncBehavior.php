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
use yii\base\Event;
use yii\base\InvalidConfigException;
use yii\db\AfterSaveEvent;
use yii\db\BaseActiveRecord;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;

class RedisSyncBehavior extends Behavior
{
	public const EVENT_REDIS_SYNC = 'redisSync';

	public $keyPrefix;
	public $attributes;

	public function init(): void
	{
		parent::init();
		if (!is_string($this->keyPrefix)) {
			throw new InvalidConfigException('The "keyPrefix" property must be a string.');
		}
		if (!ArrayHelper::isIndexed($this->attributes)) {
			throw new InvalidConfigException('The "attributes" property must be an indexed array.');
		}
	}

	public function events(): array
	{
		return [
			BaseActiveRecord::EVENT_AFTER_INSERT => 'refreshInRedisAfterSave',
			BaseActiveRecord::EVENT_AFTER_UPDATE => 'refreshInRedisAfterSave',
			BaseActiveRecord::EVENT_AFTER_DELETE => 'deleteFromRedisAfterDelete',
		];
	}

	public function refreshInRedisAfterSave(AfterSaveEvent $event): void
	{
		$changedAttributes = $event->changedAttributes;
		foreach ($this->attributes as $attribute) {
			if (array_key_exists($attribute, $changedAttributes)) {
				$this->refreshInRedis(true);
				return;
			}
		}
	}

	public function deleteFromRedisAfterDelete(Event $event): void
	{
		$this->deleteFromRedis();
	}

	protected function getRedisKey(): string
	{
		return Yii::$app->redis->buildKey($this->keyPrefix, $this->owner->primaryKey);
	}

	public function refreshInRedis(bool $sync = false): void
	{
		$owner = $this->owner;
		$redis = Yii::$app->redis;
		$key = $this->redisKey;
		$ttl = $redis->timeToLive;
		if ($sync || !$redis->expire($key, $ttl)) {
			$owner->validate();
			$json = Json::encode($owner->getAttributes($this->attributes));
			$redis->setex($key, $ttl, $json);
		}
		$owner->trigger(self::EVENT_REDIS_SYNC);
	}

	public function deleteFromRedis(): void
	{
		Yii::$app->redis->del($this->redisKey);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
