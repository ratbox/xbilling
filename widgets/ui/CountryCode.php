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

use app\validators\CountryCodeListValidator;
use yii\base\Widget;
use yii\helpers\Html;

class CountryCode extends Widget
{
	public $code;

	public function run(): string
	{
		static $names;
		if (!isset($names)) {
			$names = CountryCodeListValidator::map();
		}
		$code = $this->code;
		$name = $names[$code] ?? null;
		if (!is_string($name)) {
			return Html::tag('span', '&ndash;', [
				'class' => 'text-light',
			]);
		}
		$icon = FlagIcon::widget([
			'countryCode' => $code,
		]);
		return Html::tag('span', $icon . ' ' . Html::encode($code), [
			'class' => 'text-monospace text-nowrap',
			'data-toggle' => 'tooltip',
			'data-placement' => 'right',
			'title' => $name,
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
