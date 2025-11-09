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

use DateTimeZone;
use IntlTimeZone;
use Yii;
use yii\base\InvalidConfigException;
use yii\validators\Validator;

class TimeZoneValidator extends Validator
{
	public $strict = false;

	public function init(): void
	{
		parent::init();
		if (!is_bool($this->strict)) {
			throw new InvalidConfigException('The "strict" property must be a boolean.');
		}
	}

	public function validateAttribute($model, $attribute): void
	{
		$timeZone = $model->$attribute;
		if (is_string($timeZone)) {
			foreach (self::map() as $canonical => $_) {
				if (strcasecmp($timeZone, $canonical) === 0) {
					$model->$attribute = $canonical;
					return;  /* found */
				}
			}
		}
		if (!$this->strict) {
			$model->$attribute = 'UTC';
		} elseif (is_scalar($timeZone)) {
			$model->addError($attribute, Yii::t('validators', 'Invalid time zone "{0}".', $timeZone));
		} else {
			$model->addError($attribute, Yii::t('validators', 'Invalid value type: {0}.', gettype($timeZone)));
		}
	}

	public static function map(): array
	{
		static $timeZones = [];
		if (empty($timeZones)) {
			$language = Yii::$app->language;
			foreach (DateTimeZone::listIdentifiers() as $timeZone) {
				if ($timeZone === 'Europe/Kyiv') {
					$timeZone = 'Europe/Kiev';
				}
				$intlTimeZone = IntlTimeZone::createTimeZone($timeZone);
				$displayLong = $intlTimeZone->getDisplayName(false, IntlTimeZone::DISPLAY_LONG, $language);
				$displayName = "{$timeZone} – {$displayLong}";
				if (strncmp($displayLong, 'GMT', 3) !== 0) {
					$intlTimeZone->getOffset(0, false, $rawOffset, $dstOffset);
					$offset = round($rawOffset / 60 / 60 / 1000);
					$displayName .= sprintf(' (UTC%+d)', $offset);
				}
				$timeZones[$timeZone] = $displayName;
			}
		}
		return $timeZones;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
