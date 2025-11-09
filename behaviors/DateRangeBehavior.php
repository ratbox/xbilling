<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\behaviors;

use DateTime;
use DateTimeZone;
use kartik\daterange\DateRangeBehavior as KartikDateRangeBehavior;
use Yii;
use yii\base\InvalidConfigException;

class DateRangeBehavior extends KartikDateRangeBehavior
{
	public $attribute = 'date_range';
	public $separator = ' – ';
	public $timeZoneAttribute;
	public $dateTimeFormat = 'Y-m-d H:i';

	private $dateRange = null;

	public function init(): void
	{
		parent::init();
		if (isset($this->timeZoneAttribute) && !is_string($this->timeZoneAttribute)) {
			throw new InvalidConfigException('The "timeZoneAttribute" property must be a string.');
		}
		if (!is_string($this->dateTimeFormat)) {
			throw new InvalidConfigException('The "dateTimeFormat" property must be a string.');
		}
	}

	public function getDate_range(): string
	{
		if (!isset($this->dateRange)) {
			$owner = $this->owner;
			$dateStart = $owner->getAttribute($this->dateStartAttribute);
			$dateEnd = $owner->getAttribute($this->dateEndAttribute);
			if (isset($dateStart, $dateEnd)) {
				if (isset($this->timeZoneAttribute)) {
					$timeZone = $owner->getAttribute($this->timeZoneAttribute);
				} else {
					$timeZone = Yii::$app->timeZone;
				}
				$timeZone = new DateTimeZone($timeZone);
				$date = new DateTime('now', $timeZone);
				$date->setTimestamp($dateStart);
				$dateStart = $date->format($this->dateTimeFormat);
				$date->setTimestamp($dateEnd);
				$dateEnd = $date->format($this->dateTimeFormat);
				$this->dateRange = $dateStart . $this->separator . $dateEnd;
			} else {
				$this->dateRange = '';  // Make KartikDateRangeBehavior::afterValidate() happy
			}
		}
		return $this->dateRange;
	}

	public function setDate_range($value): void
	{
		$this->dateRange = $value;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
