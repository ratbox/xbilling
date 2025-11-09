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

class CountWithLimit extends Widget
{
	public $count;
	public $limit = null;
	public $infinityValue = null;
	public $infinityText = '&infin;';
	public $unlimitedValue = null;
	public $options = null;
	public $limitOptions = null;

	public function init(): void
	{
		parent::init();
		if (!isset($this->count)) {
			throw new InvalidConfigException('The "count" property must be set.');
		}
		if (!is_string($this->infinityText)) {
			throw new InvalidConfigException('The "infinityText" property must be a string.');
		}
		if (isset($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
		if (isset($this->limitOptions) && !ArrayHelper::isAssociative($this->limitOptions)) {
			throw new InvalidConfigException('The "limitOptions" property must be an associative array.');
		}
	}

	public function run(): string
	{
		if ($this->count === $this->infinityValue) {
			return Html::encode($this->infinityText, false);
		}
		$html = Html::encode($this->count, false);
		if ($this->limit !== $this->unlimitedValue) {
			$limitOptions = [
				'class' => ['text-sm'],
			];
			if (!empty($this->limitOptions)) {
				$limitOptions = ArrayHelper::merge($limitOptions, $this->limitOptions);
			}
			$html .= Html::tag('span', ' / ' . Html::encode($this->limit, false), $limitOptions);
		}
		$options = [
			'class' => ['text-nowrap', 'text-monospace'],
		];
		if (!empty($this->options)) {
			$options = ArrayHelper::merge($options, $this->options);
		}
		return Html::tag('span', $html, $options);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
