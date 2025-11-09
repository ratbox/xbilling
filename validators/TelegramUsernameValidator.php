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
use yii\validators\RegularExpressionValidator;

class TelegramUsernameValidator extends RegularExpressionValidator
{
	public const PATTERN = '[[:alnum:]_]{5,32}';

	public function init(): void
	{
		$pattern = self::PATTERN;
		$this->pattern = "{^@?{$pattern}$}";
		parent::init();
	}

	public function validateAttribute($model, $attribute): void
	{
		$this->message = Yii::t('validators', 'Telegram username must be from 5 to 32 characters long.');
		parent::validateAttribute($model, $attribute);
		$model->$attribute = ltrim($model->$attribute, '@');
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
