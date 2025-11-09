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

use app\math\Number;
use yii\base\Behavior;
use yii\base\InvalidConfigException;
use yii\db\ActiveRecord;
use yii\helpers\ArrayHelper;

class DecimalBehavior extends Behavior
{
	public $attributes;

	public function init(): void
	{
		parent::init();
		if (!ArrayHelper::isAssociative($this->attributes)) {
			throw new InvalidConfigException('The "attributes" property must be an array.');
		}
	}

	public function events(): array
	{
		return [
			ActiveRecord::EVENT_INIT => 'makeNumbers',
			ActiveRecord::EVENT_AFTER_FIND => 'makeNumbers',
			ActiveRecord::EVENT_AFTER_REFRESH => 'makeNumbers',
			ActiveRecord::EVENT_AFTER_VALIDATE => 'makeNumbers',
			ActiveRecord::EVENT_BEFORE_INSERT => 'stringifyNumbers',
			ActiveRecord::EVENT_BEFORE_UPDATE => 'stringifyNumbers',
		];
	}

	public function makeNumbers(): void
	{
		$model = $this->owner;
		foreach ($this->attributes as $attribute => $specification) {
			$value = $model->$attribute;
			if (isset($value)) {
				if (is_array($specification)) {
					$class = $specification['class'];
					$args = $specification['args'] ?? [];
				} else {
					$class = Number::class;
					$args = $specification;
					if (!is_array($args)) {
						$args = [$args];
					}
				}
				if (!($value instanceof $class)) {
					$model->$attribute = new $class($value, ...$args);
				}
			}
		}
	}

	public function stringifyNumbers(): void
	{
		$model = $this->owner;
		foreach ($this->attributes as $attribute => $_) {
			$model->$attribute = (string)$model->$attribute;
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
