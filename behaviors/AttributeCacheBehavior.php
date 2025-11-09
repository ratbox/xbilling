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

use yii\db\BaseActiveRecord;

class AttributeCacheBehavior extends GetterCacheBehavior
{
	public function events(): array
	{
		return [
			BaseActiveRecord::EVENT_AFTER_INSERT => 'saveCachedAttributes',
			BaseActiveRecord::EVENT_AFTER_UPDATE => 'saveCachedAttributes',
		];
	}

	public function saveCachedAttributes(): void
	{
		$owner = $this->owner;
		foreach ($this->cache as $name => $value) {
			$setter = 'cachedSet' . $name;
			if (method_exists($owner, $setter)) {
				$owner->$setter($value);
			}
		}
	}

	public function __set($name, $value)
	{
		if (method_exists($this->owner, 'cachedSet' . $name)) {
			$this->cache[$name] = $value;
		} else {
			parent::__set($name, $value);
		}
	}

	public function canSetProperty($name, $checkVars = true): bool
	{
		return method_exists($this->owner, 'cachedSet' . $name) || parent::canSetProperty($name, $checkVars);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
