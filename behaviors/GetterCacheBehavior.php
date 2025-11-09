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

use yii\base\Behavior;

class GetterCacheBehavior extends Behavior
{
	protected $cache = [];

	public function __get($name)
	{
		if (array_key_exists($name, $this->cache)) {
			return $this->cache[$name];
		}
		$getter = 'cachedGet' . $name;
		if (method_exists($this->owner, $getter)) {
			return $this->cache[$name] = $this->owner->$getter();
		}
		return parent::__get($name);
	}

	public function canGetProperty($name, $checkVars = true): bool
	{
		return method_exists($this->owner, 'cachedGet' . $name) || parent::canGetProperty($name, $checkVars);
	}

	public function clearGetterCache(string $name = null): void
	{
		if (isset($name)) {
			unset($this->cache[$name]);
		} else {
			$this->cache = [];
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
