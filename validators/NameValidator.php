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

use yii\validators\StringValidator;

class NameValidator extends StringValidator
{
	public $skipOnEmpty = false;

	public function validateAttribute($model, $attribute): void
	{
		if ($this->isEmpty($model->$attribute)) {
			$model->$attribute = '';
		} else {
			$value = $model->$attribute;
			if (is_string($value)) {
				$value = preg_replace('{[[:space:]]+}', ' ', $value);
				$value = trim($value);
				$model->$attribute = $value;
			}
		}
		parent::validateAttribute($model, $attribute);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
