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

class CountryCodeListValidator extends ArrayIntersectValidator
{
	public $compare = 'strcasecmp';

	public function init(): void
	{
		$this->range = array_keys(self::map());
		parent::init();
	}

	public static function map(): array
	{
		static $countries;
		if (empty($countries)) {
			$language = strtok(Yii::$app->language, '-_');
			$countries = require Yii::getAlias("@vendor/umpirsky/country-list/data/{$language}/country.php");
			if ($language === 'ru') {
				$countries['AE'] = 'Объединенные Арабские Эмираты';
				$countries['MD'] = 'Молдавия';
			}
			foreach ($countries as $code => &$name) {
				$name = mb_convert_case($name, MB_CASE_TITLE, 'UTF-8');
				$name = "{$code} – {$name}";
			}
		}
		return $countries;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
