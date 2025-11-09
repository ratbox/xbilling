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
use yii\base\DynamicModel;
use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;
use yii\validators\Validator;

class MultipleInputValidator extends Validator
{
	public $skipOnEmpty = false;
	public $min = null;
	public $max = null;
	public $rules;

	public function init(): void
	{
		parent::init();
		if (isset($this->min) && !is_int($this->min)) {
			throw new InvalidConfigException('The "min" property must be an integer.');
		}
		if (isset($this->max) && !is_int($this->max)) {
			throw new InvalidConfigException('The "max" property must be an integer.');
		}
		if (isset($this->min, $this->max) && $this->min > $this->max) {
			throw new InvalidConfigException('The "min" property must not be greater than the "max" property.');
		}
		if (!ArrayHelper::isIndexed($this->rules)) {
			throw new InvalidConfigException('The "rules" property must be an indexed array.');
		}
	}

	public function validateAttribute($model, $attribute): void
	{
		$rows = $model->$attribute;
		if ($this->isEmpty($rows)) {
			$rows = [];
		}
		if (!ArrayHelper::isIndexed($rows)) {
			$model->addError($attribute, Yii::t('validators', 'Value must be an array.'));
			return;
		}
		$count = count($rows);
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
		$rules = $this->rules;
		foreach ($rows as $i => &$row) {
			foreach ($rules as $rule) {
				if (is_array($rule[0])) {
					foreach ($rule[0] as $attribute) {
						$row[$attribute] ??= null;
					}
				} else {
					$row[$rule[0]] ??= null;
				}
			}
			$dynamicModel = DynamicModel::validateData($row, $rules);
			foreach ($dynamicModel->errors as $dynamicAttribute => $errors) {
				$model->addErrors(["{$attribute}[{$i}][{$dynamicAttribute}]" => $errors]);
			}
			$row = $dynamicModel->toArray();
		}
		/*
		 * Deleting a row inbetween other rows turns multiple input array
		 * into an object (since JS doesn't support sparse arrays), so we
		 * must reindex it and overwrite the initial attribute.
		 */
		$model->$attribute = array_values($rows);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
