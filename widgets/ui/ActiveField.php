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

use yii\bootstrap4\ActiveField as YiiActiveField;
use yii\helpers\Html;

class ActiveField extends YiiActiveField
{
	public function setPrepend($prepend): void
	{
		if (is_array($prepend)) {
			$prepend = implode('', $prepend);
		}
		$prepend = Html::tag('div', $prepend, [
			'class' => 'input-group-prepend',
		]);
		$this->inputTemplate = Html::tag('div', $prepend . '{input}', [
			'class' => 'input-group input-group-sm',
		]);
	}

	public function setAppend($append): void
	{
		if (is_array($append)) {
			$append = implode('', $append);
		}
		$append = Html::tag('div', $append, [
			'class' => 'input-group-append',
		]);
		$this->inputTemplate = Html::tag('div', '{input}' . $append, [
			'class' => 'input-group input-group-sm',
		]);
	}

	public function checkbox($options = [], $enclosedByLabel = true)
	{
		$model = $this->model;
		$attribute = $this->attribute;
		$label = Html::encode($model->getAttributeLabel($attribute));
		if (isset($options['append'])) {
			$label .= ' ' . $options['append'];
		}
		$label = Html::activeLabel($model, $attribute, [
			'label' => $label,
			'class' => 'custom-control-label',
		]);
		$options['label'] = $label;
		return parent::checkbox($options, $enclosedByLabel);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
