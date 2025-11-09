<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\integration;

use yii\base\InvalidConfigException;
use yii\helpers\Html;

class Script extends BaseJsWidget
{
	public $base64 = false;

	public function init(): void
	{
		parent::init();
		if (!is_bool($this->base64)) {
			throw new InvalidConfigException('The "base64" property must be a boolean.');
		}
	}

	public function run(): string
	{
		if ($this->base64) {
			return Html::script('', [
				'src' => 'data:text/javascript;base64,' . base64_encode($this->js),
			]);
		}
		return Html::script($this->js);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
