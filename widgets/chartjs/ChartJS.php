<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling cloud anti-fraud software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\chartjs;

use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class ChartJS extends Widget
{
	public $options = [];

	public function init(): void
	{
		parent::init();
		if (!empty($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
	}

	public function run(): string
	{
		AssetBundle::register($this->view);
		return Html::tag('canvas', '', $this->options);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
