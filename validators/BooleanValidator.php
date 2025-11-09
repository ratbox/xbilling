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

use Yii;
use yii\validators\Validator;

class BooleanValidator extends Validator
{
	public function validateAttribute($model, $attribute): void
	{
		$value = $model->$attribute;
		if (!is_scalar($value)) {
			$model->addError($attribute, Yii::t('validators', 'Invalid value type: {0}.', gettype($value)));
			return;
		}
		$filteredValue = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
		if (!is_bool($filteredValue)) {
			$model->addError($attribute, Yii::t('validators', 'Invalid value "{0}".', $value));
			return;
		}
		$model->$attribute = $filteredValue;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
