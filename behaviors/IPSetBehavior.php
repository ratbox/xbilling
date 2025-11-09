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

use app\ipset\IPSet; // TODO: consider "ipset" module
use Yii;
use yii\base\Behavior;
use yii\base\InvalidConfigException;
use yii\db\BaseActiveRecord;
use yii\helpers\ArrayHelper;

class IPSetBehavior extends Behavior
{
	/*
	 * Active record attribute to Redis key prefix map:
	 *
	 * 'attributes' => [
	 *   'ip_blacklist' => 'black',
	 *   'ip_whitelist' => 'white',
	 * ]
	 */
	public $attributes;

	public function init(): void
	{
		parent::init();
		if (!ArrayHelper::isAssociative($this->attributes)) {
			throw new InvalidConfigException('The "attributes" property must be an associative array.');
		}
	}

	public function events(): array
	{
		return [
			BaseActiveRecord::EVENT_BEFORE_INSERT => 'saveInRedis',
			BaseActiveRecord::EVENT_BEFORE_UPDATE => 'saveInRedis',
			BaseActiveRecord::EVENT_AFTER_DELETE => 'deleteFromRedis',
			RedisSyncBehavior::EVENT_REDIS_SYNC => 'refreshInRedis',
		];
	}

	protected function saveInRedis(): void
	{
		$owner = $this->owner;
		$dirtyAttributes = $owner->dirtyAttributes;
		foreach ($this->attributes as $attribute => $prefix) {
			if (array_key_exists($attribute, $dirtyAttributes)) {
				if (is_callable($prefix)) {
					$prefix = $prefix();
				}
				$ipset = $this->getIPSet($prefix);
				$ipset->delete();
				$ipset->store($owner->$attribute);
				$ipset->load();
				$owner->$attribute = (string)$ipset;
			}
		}
	}

	protected function deleteFromRedis(): void
	{
		foreach ($this->attributes as $attribute => $prefix) {
			if (is_callable($prefix)) {
				$prefix = $prefix();
			}
			$ipset = $this->getIPSet($prefix);
			$ipset->delete();
		}
	}

	protected function refreshInRedis(): void
	{
		foreach ($this->attributes as $attribute => $prefix) {
			if (is_callable($prefix)) {
				$prefix = $prefix();
			}
			$ipset = $this->getIPSet($prefix);
			$ipset->expire();
		}
	}

	private function getIPSet(string $prefix): IPSet
	{
		$redis = Yii::$app->redis;
		$key = $redis->buildKey($prefix, $this->owner->primaryKey);
		return new IPSet($key, $redis->timeToLive, $this->maxEntries);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
