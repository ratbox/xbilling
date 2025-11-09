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

use app\models\IPSL;
use Yii;
use yii\base\Behavior;
use yii\base\InvalidConfigException;
use yii\db\BaseActiveRecord;
use yii\helpers\ArrayHelper;

class IPASNListBehavior extends Behavior
{
	public $blacklistPrefix;
	public $whitelistPrefix;
	public $maxEntries;

	private $blacklist;
	private $whitelist;

	public function init(): void
	{
		parent::init();

		if (!is_string($this->blacklistPrefix) && !ArrayHelper::isIndexed($this->blacklistPrefix)) {
			throw new InvalidConfigException('The "blacklistPrefix" property must be a string or an indexed array.');
		}
		if (!is_string($this->whitelistPrefix) && !ArrayHelper::isIndexed($this->whitelistPrefix)) {
			throw new InvalidConfigException('The "whitelistPrefix" property must be a string or an indexed array.');
		}
		if (!is_int($this->maxEntries) || $this->maxEntries <= 0) {
			throw new InvalidConfigException('The "maxEntries" property must be an integer greater than 0.');
		}
	}

	public function events(): array
	{
		return [
			BaseActiveRecord::EVENT_AFTER_INSERT => 'saveIPSLInRedis',
			BaseActiveRecord::EVENT_AFTER_UPDATE => 'saveIPSLInRedis',
			BaseActiveRecord::EVENT_AFTER_DELETE => 'deleteIPSLFromRedis',
			RedisSyncBehavior::EVENT_REDIS_SYNC => 'refreshIPSLInRedis',
		];
	}

	public function getIPSL($prefix): IPSL
	{
		$redis = Yii::$app->redis;
		$key = $redis->buildKey($prefix, $this->owner->primaryKey);
		return new IPSL($key, $redis->timeToLive, $this->maxEntries);
	}

	public function checkIPSL(string $attribute, string $ip): ?string
	{
		$prefixProperty = $attribute . 'Prefix';
		$ipsl = $this->getIPSL($this->$prefixProperty);
		return (string)$ipsl->test($ip);
	}

	public function getBlacklist(): string
	{
		if (!isset($this->blacklist)) {
			$ipsl = $this->getIPSL($this->blacklistPrefix);
			$ipsl->load();
			$this->blacklist = (string)$ipsl;
		}

		return $this->blacklist;
	}

	public function setBlacklist($value): void
	{
		if (is_array($value)) {
			$this->blacklist = implode(' ', $value);
		} elseif (is_string($value)) {
			$this->blacklist = $value;
		}
	}

	public function getWhitelist(): string
	{
		if (!isset($this->whitelist)) {
			$ipsl = $this->getIPSL($this->whitelistPrefix);
			$ipsl->load();
			$this->whitelist = (string)$ipsl;
		}

		return $this->whitelist;
	}

	public function setWhitelist($value): void
	{
		if (is_array($value)) {
			$this->whitelist = implode(' ', $value);
		} elseif (is_string($value)) {
			$this->whitelist = $value;
		}
	}

	public function saveIPSLInRedis(): void
	{
		if (isset($this->blacklist)) {
			$ipsl = $this->getIPSL($this->blacklistPrefix);
			$ipsl->delete();
			$ipsl->store($this->blacklist);
		}
		if (isset($this->whitelist)) {
			$ipsl = $this->getIPSL($this->whitelistPrefix);
			$ipsl->delete();
			$ipsl->store($this->whitelist);
		}
	}

	public function deleteIPSLFromRedis(): void
	{
		$ipsl = $this->getIPSL($this->blacklistPrefix);
		$ipsl->delete();
		$ipsl = $this->getIPSL($this->whitelistPrefix);
		$ipsl->delete();
	}

	public function refreshIPSLInRedis(): void
	{
		$ipsl = $this->getIPSL($this->blacklistPrefix);
		$ipsl->expire();
		$ipsl = $this->getIPSL($this->whitelistPrefix);
		$ipsl->expire();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
