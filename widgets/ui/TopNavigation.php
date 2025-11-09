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

use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\Html;

class TopNavigation extends Widget
{
	public $items;

	public function init(): void
	{
		parent::init();
		if (!is_array($this->items)) {
			throw new InvalidConfigException('The "items" property must be an array.');
		}
	}

	public function run(): string
	{
		$items = [];
		foreach ($this->items as $key => $value) {
			if (is_int($key)) {
				$items[] = $value;
			} elseif ($value) {
				$items[] = $key;
			}
		}
		if (empty($items)) {
			return '';
		}
		return Html::ul($items, [
			'encode' => false,
			'class' => 'list-unstyled actions d-flex justify-content-center text-xs',
			'itemOptions' => [
				'class' => 'mx-2 text-nowrap',
			],
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
