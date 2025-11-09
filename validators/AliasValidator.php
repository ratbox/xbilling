<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\validators;

use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;
use yii\validators\Validator;

class AliasValidator extends Validator
{
	public $aliases;

	public function init(): void
	{
		parent::init();
		$aliases = $this->aliases;
		if (!ArrayHelper::isAssociative($aliases)) {
			throw new InvalidConfigException('The "aliases" property must be an associative array.');
		}
		$this->aliases = array_change_key_case($aliases, CASE_LOWER);
	}

	public function validateAttribute($model, $attribute): void
	{
		$value = $model->$attribute;
		if (is_string($value)) {
			$value = strtolower($value);
			$aliases = $this->aliases;
			if (array_key_exists($value, $aliases)) {
				$model->$attribute = $aliases[$value];
			}
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
