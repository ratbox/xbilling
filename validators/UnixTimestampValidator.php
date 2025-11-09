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

class UnixTimestampValidator extends Validator
{
	public function validateAttribute($model, $attribute): void
	{
		$timestamp = $model->$attribute;
		if (!is_numeric($timestamp)) {
			$model->addError($attribute, Yii::t('validators', 'Invalid value type: {0}.', gettype($timestamp)));
			return;
		}
		$timestamp = filter_var($timestamp, FILTER_VALIDATE_INT, [
			'options' => [
				'min_range' => 0,
			],
			'flags' => FILTER_NULL_ON_FAILURE,
		]);
		if (!is_int($timestamp)) {
			$model->addError($attribute, Yii::t('validators', 'Invalid Unix timestamp "{0}".', $model->$attribute));
			return;
		}
		$model->$attribute = $timestamp;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
