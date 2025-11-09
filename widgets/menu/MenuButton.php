<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\menu;

use yii\base\InvalidConfigException;
use yii\base\Widget;

class MenuButton extends Widget
{
	public $target;

	public function init(): void
	{
		parent::init();
		if (!is_string($this->target)) {
			throw new InvalidConfigException('The "target" property must be a string.');
		}
	}

	public function run(): string
	{
		AssetBundle::register($this->view);
		return $this->render('menubutton', [
			'options' => [
				'type' => 'button',
				'class' => 'navbar-toggler order-1 collapsed',
				'data' => [
					'toggle' => 'collapse',
					'target' => $this->target,
				],
			],
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
