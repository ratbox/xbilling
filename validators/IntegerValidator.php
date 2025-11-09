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

use yii\validators\NumberValidator;

class IntegerValidator extends NumberValidator
{
	public function init(): void
	{
		$this->integerOnly = true;
		parent::init();
	}

	public function validateAttribute($model, $attribute): void
	{
		parent::validateAttribute($model, $attribute);
		if (!$model->hasErrors($attribute)) {
			$model->$attribute = (int)$model->$attribute;
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
