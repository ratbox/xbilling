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

use DateInterval;
use DateTime;
use DateTimeZone;
use Exception;
use Yii;
use yii\base\InvalidConfigException;
use yii\validators\Validator;

class DateTimeValidator extends Validator
{
	public $timeZoneAttribute = null;
	public $add = null;

	public function init(): void
	{
		parent::init();
		if (isset($this->timeZoneAttribute) && !is_string($this->timeZoneAttribute)) {
			throw new InvalidConfigException('The "timeZoneAttribute" property must be a string.');
		}
		if (isset($this->add) && !is_string($this->add)) {
			throw new InvalidConfigException('The "add" property must be a string.');
		}
	}

	public function validateAttribute($model, $attribute): void
	{
		$date = $model->$attribute;
		if (is_numeric($date)) {
			$timestamp = filter_var($date, FILTER_VALIDATE_INT, [
				'options' => [
					'min_range' => 0,
				],
				'flags' => FILTER_NULL_ON_FAILURE,
			]);
			if (is_int($timestamp)) {
				$model->$attribute = $timestamp;
			} else {
				$model->addError($attribute, Yii::t('validators', 'Invalid Unix timestamp "{0}".', $date));
			}
		} elseif (is_string($date)) {
			try {
				$timeZoneAttribute = $this->timeZoneAttribute;
				if (isset($timeZoneAttribute)) {
					$timeZone = $model->$timeZoneAttribute;
				} else {
					$timeZone = Yii::$app->timeZone;
				}
				$timeZone = new DateTimeZone($timeZone);
				$dateTime = new DateTime($model->$attribute, $timeZone);
				if (isset($this->add)) {
					$dateTime->add(new DateInterval($this->add));
				}
				$model->$attribute = $dateTime->getTimestamp();
			} catch (Exception $e) {
				$model->addError($attribute, Yii::t('validators', 'Failed to parse date "{0}".', $date));
			}
		} else {
			$model->addError($attribute, Yii::t('validators', 'Invalid value type: {0}.', gettype($date)));
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
