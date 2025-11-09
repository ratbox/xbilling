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

class NotesValidator extends StringValidator
{
	public $skipOnEmpty = false;
	public $max = 65535;  // MySQL TEXT type

	public function validateAttribute($model, $attribute): void
	{
		if ($this->isEmpty($model->$attribute)) {
			$model->$attribute = '';
		}
		parent::validateAttribute($model, $attribute);
		$model->$attribute = trim($model->$attribute);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
