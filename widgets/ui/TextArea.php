<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\ui;

use yii\base\InvalidConfigException;
use yii\helpers\Html;
use yii\widgets\InputWidget;

class TextArea extends InputWidget
{
	public $joinWith = null;

	public function init(): void
	{
		parent::init();
		if (isset($this->joinWith) && !is_string($this->joinWith)) {
			throw new InvalidConfigException('The "joinWith" property must be a string.');
		}
		$this->options['rows'] ??= 1;
	}

	public function run(): string
	{
		if ($this->hasModel()) {
			$model = $this->model;
			$attribute = $this->attribute;
			$value = $model->$attribute;
		} else {
			$value = $this->value;
		}
		if (is_array($value) && isset($this->joinWith)) {
			$value = implode($this->joinWith, $value);
		}
		if (isset($model, $attribute)) {
			$model->$attribute = $value;
			return Html::activeTextarea($model, $attribute, $this->options);
		}
		return Html::textarea($this->name, $value, $this->options);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
