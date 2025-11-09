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
use yii\helpers\ArrayHelper;
use yii\validators\Validator;

class ArrayIntersectValidator extends Validator
{
	public $skipOnEmpty = false;
	public $range;
	public $compare = 'strcmp';
	public $strict = false;
	public $min = null;
	public $max = null;
	public $clearIfAll = false;

	public function init(): void
	{
		parent::init();
		if (!ArrayHelper::isIndexed($this->range)) {
			throw new InvalidConfigException('The "range" property must be an indexed array.');
		}
		if (!is_callable($this->compare)) {
			throw new InvalidConfigException('The "compare" property must be a callable.');
		}
		if (!is_bool($this->strict)) {
			throw new InvalidConfigException('The "strict" property must be a boolean.');
		}
		if (isset($this->min) && !is_int($this->min)) {
			throw new InvalidConfigException('The "min" property must be an integer.');
		}
		if (isset($this->max) && !is_int($this->max)) {
			throw new InvalidConfigException('The "max" property must be an integer.');
		}
		if (isset($this->min, $this->max) && $this->min > $this->max) {
			throw new InvalidConfigException('The "min" property must not be greater than the "max" property.');
		}
		if (!is_bool($this->clearIfAll)) {
			throw new InvalidConfigException('The "clearIfAll" property must be a boolean.');
		}
	}

	public function validateAttribute($model, $attribute): void
	{
		$array = $model->$attribute;
		if ($this->isEmpty($array)) {
			$array = [];
		}
		if (!ArrayHelper::isIndexed($array)) {
			$model->addError($attribute, Yii::t('validators', 'Value must be an array.'));
			return;
		}
		$compare = $this->compare;
		$compare = function ($lhs, $rhs) use ($compare) {
			return is_scalar($lhs) && is_scalar($rhs) ? $compare($lhs, $rhs) : 1;
		};
		/*
		 * Canonical array goes first to canonicalize keys/values being validated.
		 */
		$array = array_unique($array, SORT_REGULAR);
		$range = array_unique($this->range, SORT_REGULAR);
		$canonical = array_uintersect($range, $array, $compare);
		if ($this->strict) {
			$invalid = array_udiff($array, $range, $compare);
			if (!empty($invalid)) {
				foreach ($invalid as $value) {
					if (is_scalar($value)) {
						$model->addError($attribute, Yii::t('validators', 'Invalid value "{0}".', $value));
					} else {
						$model->addError($attribute, Yii::t('validators', 'Invalid value type: {0}.', gettype($value)));
					}
				}
				return;
			}
		}
		$count = count($canonical);
		$min = $this->min;
		if (isset($min) && $count < $min) {
			$model->addError($attribute, Yii::t('validators', 'Too few elements (at least {0} required).', $min));
			return;
		}
		$max = $this->max;
		if (isset($max) && $count > $max) {
			$model->addError($attribute, Yii::t('validators', 'Too many elements (at most {0} allowed).', $max));
			return;
		}
		if ($this->clearIfAll && $count >= count($range)) {
			$canonical = [];
		}
		$model->$attribute = array_values($canonical);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
