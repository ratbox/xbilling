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

// TODO: is it really needed? UUIDs are never entered by user into new records, but taken from models.
class UUIDValidator extends Validator
{
	public const PATTERN = '[[:xdigit:]]{8}(?:-[[:xdigit:]]{4}){3}-[[:xdigit:]]{12}';

	public static function isUUID($id): bool
	{
		$pattern = self::PATTERN;
		return (bool)preg_match("{^{$pattern}$}", $id);
	}

	public function validateAttribute($model, $attribute): void
	{
		$id = $model->$attribute;
		if (!is_string($id)) {
			$model->addError($attribute, Yii::t('validators', 'Invalid value type: {0}.', gettype($id)));
		} elseif (self::isUUID($id)) {
			$model->$attribute = strtolower($id);
		} else {
			$model->addError($attribute, Yii::t('validators', 'Invalid ID "{0}".', $id));
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
