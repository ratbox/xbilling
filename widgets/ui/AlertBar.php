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

class AlertBar extends Widget
{
	public $mainText;
	public $ctaText;
	public $url;
	public $options = [];

	public function init(): void
	{
		parent::init();
		if (!is_string($this->mainText)) {
			throw new InvalidConfigException('The "mainText" property must be a string.');
		}
		if (isset($this->ctaText) && !is_string($this->ctaText)) {
			throw new InvalidConfigException('The "ctaText" property must be a string.');
		}
		if (isset($this->url) && !is_array($this->url) && !is_string($this->url)) {
			throw new InvalidConfigException('The "url" property must be an array or a string.');
		}
		if (!empty($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
	}

	public function run(): string
	{
		$html = Html::encode($this->mainText, false);
		if (isset($this->ctaText)) {
			$html .= ' ' . Html::tag('span', Html::encode($this->ctaText, false) . ' <i class="fa-solid fa-angle-right"></i>', [
				'class' => 'text-nowrap',
			]);
		}
		$options = [
			'class' => ['d-block', 'text-center', 'font-weight-bold'],
		];
		if (!empty($this->options)) {
			$options = ArrayHelper::merge($options, $this->options);
		}
		if (isset($this->url)) {
			$html = Html::a($html, $this->url, $options);
		} else {
			$html = Html::tag('div', $html, $options);
		}
		return $html;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
