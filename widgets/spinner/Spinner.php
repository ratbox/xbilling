<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\spinner;

use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class Spinner extends Widget
{
	public $options = null;

	public function init(): void
	{
		parent::init();
		if (isset($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
	}

	public function run(): string
	{
		$options = [
			'class' => [
				'spinner',
			],
			'style' => [
				'width' => '32px',
				'height' => '32px',
			],
		];
		if (isset($this->options)) {
			$options = ArrayHelper::merge($options, $this->options);
		}
		AssetBundle::register($this->view);
		return Html::tag('i', '', $options);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
