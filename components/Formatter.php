<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\components;

use app\math\Number;
use Yii;
use yii\i18n\Formatter as YiiFormatter;

class Formatter extends YiiFormatter
{
	public function asPercent($value, $decimals = null, $options = [], $textOptions = []): string
	{
		if (!is_numeric($value)) {
			$value = (string)$value;
		}
		return parent::asPercent($value, $decimals, $options, $textOptions);
	}

	public function asCurrency($value, $currency = null, $options = [], $textOptions = []): string
	{
		if (!is_numeric($value)) {
			$value = (string)$value;
		}
		return parent::asCurrency($value, $currency, $options, $textOptions);
	}

	public function asDollars($amount, int $decimals = 0): string
	{
		$string = (string)Number::make($amount, $decimals);
		$string = $this->asDecimal($string);
		$string = str_replace(' ', '&thinsp;', $string);
		if (Yii::$app->language === 'ru-RU') {
			$string .= '&thinsp;$';
		} else {
			$string = '$&thinsp;' . $string;
		}
		return $string;
	}

	public function asTruncatedString(string $string, int $maxLength): string
	{
		if (mb_strlen($string) > abs($maxLength)) {
			if ($maxLength >= 0) {
				$string = mb_substr($string, 0, $maxLength) . '…';
			} else {
				$string = '…' . mb_substr($string, $maxLength);
			}
		}
		return $string;
	}

	public function asTruncatedEmail(string $email, int $maxLength = 36): string
	{
		if (mb_strlen($email) > $maxLength) {
			[$username, $hostname] = explode('@', $email, 2);
			$userLength = mb_strlen($username);
			$hostLength = mb_strlen($hostname);
			if ($userLength > $hostLength) {
				$username = $this->asTruncatedString($username, $maxLength - $hostLength - 1);
			} else {
				$hostname = $this->asTruncatedString($hostname, $maxLength - $userLength - 1);
			}
			$email = "$username@$hostname";
		}

		return $email;
	}

	public function asDatetime($value, $format = null): string
	{
		if (!isset($value) || $value === '') {
			return '--';
		}
		return parent::asDatetime($value, $format);
	}

	public function asSubscription($expires): string
	{
		return $this->asDatetime($expires);
	}

	public function asLimit($limit, int $unlimitedValue = null): string
	{
		if (isset($unlimitedValue)) {
			if ($limit === $unlimitedValue) {
				return Yii::t('formatter', 'Unlimited');
			}
		} else {
			if ($limit === null || $limit === '') {
				return Yii::t('formatter', 'Unlimited');
			}
		}
		return (string)$limit;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
