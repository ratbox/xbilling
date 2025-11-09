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
use yii\base\InvalidConfigException;
use yii\validators\Validator;

class RangeValidator extends Validator
{
	public $range;
	public $compare = 'strcasecmp';

	public function init(): void
	{
		parent::init();
		if (!is_array($this->range)) {
			throw new InvalidConfigException('The "range" property must be an array.');
		}
		if (!is_callable($this->compare)) {
			throw new InvalidConfigException('The "compare" property must be a callable.');
		}
	}

	public function validateAttribute($model, $attribute): void
	{
		$value = $model->$attribute;
		if (is_scalar($value)) {
			foreach ($this->range as $key => $rangeValue) {
				if (is_string($key)) {
					$rangeValue = $key;
				}
				if (call_user_func($this->compare, $value, $rangeValue) === 0) {
					$model->$attribute = $rangeValue;  /* canonicalize */
					return;  /* found */
				}
			}
			$model->addError($attribute, Yii::t('validators', 'Invalid value "{0}".', $value));
		} else {
			$model->addError($attribute, Yii::t('validators', 'Invalid value type: {0}.', gettype($value)));
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
