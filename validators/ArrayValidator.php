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
use yii\validators\EachValidator;

/*
 * This is the ultimate array attribute validator that
 * aims to replace chains of separate validation and
 * filtering rules in a consistent and convenient way.
 *
 * It is also intended to be the base class for ad-hoc
 * attribute validators specific to particular models.
 */
class ArrayValidator extends EachValidator
{
	public $skipOnEmpty = false;
	public $splitBy = null;
	public $map = null;
	public $filter = null;
	public $unique = null;
	public $min = null;
	public $max = null;

	public function init(): void
	{
		parent::init();
		if (isset($this->splitBy) && !is_string($this->splitBy)) {
			throw new InvalidConfigException('The "splitBy" property must be a string.');
		}
		if (isset($this->map) && !is_callable($this->map)) {
			throw new InvalidConfigException('The "map" property must be a callable.');
		}
		if (isset($this->filter) && !is_callable($this->filter)) {
			throw new InvalidConfigException('The "filter" property must be a callable.');
		}
		if (isset($this->unique) && !is_int($this->unique)) {
			throw new InvalidConfigException('The "unique" property must be a SORT_* flag.');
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
	}

	public function validateAttribute($model, $attribute): void
	{
		$array = $model->$attribute;
		if ($this->isEmpty($array)) {
			$array = [];
		} elseif (is_string($array) && isset($this->splitBy)) {
			$array = preg_split($this->splitBy, $array, -1, PREG_SPLIT_NO_EMPTY);
		}
		if (!ArrayHelper::isIndexed($array)) {
			$model->addError($attribute, Yii::t('validators', 'Value must be an array.'));
			return;
		}
		if (isset($this->map)) {
			$array = array_map($this->map, $array);
		}
		if (isset($this->rule)) {
			$model->$attribute = $array;
			parent::validateAttribute($model, $attribute);
			if ($model->hasErrors($attribute)) {
				return;
			}
			$array = $model->$attribute;
		}
		if (isset($this->filter)) {
			$array = array_filter($array, $this->filter);
			$array = array_values($array);  /* reindex */
		}
		if (isset($this->unique)) {
			$array = array_unique($array, $this->unique);
		}
		$count = count($array);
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
		$model->$attribute = $array;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
