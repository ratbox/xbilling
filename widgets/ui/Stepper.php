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

class Stepper extends Widget
{
	private const SYMBOLS = ['①', '②', '③', '④', '⑤'];

	public $steps;
	public $currentStep;
	public $options = [];
	public $stepOptions = [];
	public $currentStepOptions = [];

	public function init(): void
	{
		parent::init();
		if (empty($this->steps) || !ArrayHelper::isIndexed($this->steps) || count($this->steps) > 5) {
			throw new InvalidConfigException('The "steps" property must be a non-empty indexed array of size up to 5.');
		}
		if (!is_int($this->currentStep) || $this->currentStep < 0 || $this->currentStep >= count($this->steps)) {
			throw new InvalidConfigException('The "currentStep" property must be a valid index of the "steps" array.');
		}
		if (!empty($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
		if (!empty($this->stepOptions) && !ArrayHelper::isAssociative($this->stepOptions)) {
			throw new InvalidConfigException('The "stepOptions" property must be an associative array.');
		}
		if (!empty($this->currentStepOptions) && !ArrayHelper::isAssociative($this->currentStepOptions)) {
			throw new InvalidConfigException('The "currentStepOptions" property must be an associative array.');
		}
	}

	public function setText(string $text): void
	{
		$this->content = Html::encode($text, false);
	}

	public function run(): string
	{
		$html = [];
		$currentStep = $this->currentStep;
		foreach ($this->steps as $i => $url) {
			$step = self::SYMBOLS[$i];
			if ($i === $currentStep) {
				$step = Html::tag('span', $step, $this->currentStepOptions);
			} else {
				$step = Html::a($step, $url, $this->stepOptions);
			}
			$html[$i] = $step;
		}
		$html = implode(' &mdash; ', $html);
		return Html::tag('div', $html, $this->options);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
