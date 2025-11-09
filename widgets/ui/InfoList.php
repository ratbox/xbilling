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
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class InfoList extends Widget
{
	public $info;

	public function init(): void
	{
		parent::init();
		if (!ArrayHelper::isAssociative($this->info)) {
			throw new InvalidConfigException('The "info" property must be an associative array.');
		}
	}

	public function run(): string
	{
		$items = [];
		foreach ($this->info as $name => $value) {
			$items[] = Html::tag('b', Html::encode($name, false), [
				'class' => 'text-uppercase'
			]) . ': ' . $value;
		}
		return Html::ul($items, [
			'encode' => false,
			'itemOptions' => [
				'class' => 'text-nowrap',
			],
			'class' => 'list-unstyled m-0 mt-1 text-xs text-light',
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
