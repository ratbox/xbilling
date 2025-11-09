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

class Collapse extends Widget
{
	public $tag = 'div';
	public $target;
	public $content;
	public $options = [];

	public function init(): void
	{
		parent::init();
		if (!is_string($this->tag)) {
			throw new InvalidConfigException('The "tag" property must be a string.');
		}
		if (!is_string($this->target)) {
			throw new InvalidConfigException('The "target" property must be a string.');
		}
		if (!is_string($this->content)) {
			throw new InvalidConfigException('The "content" property must be a string.');
		}
		if (!empty($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
	}

	public function run(): string
	{
		$options = ArrayHelper::merge($this->options, [
			'style' => 'cursor: pointer;',
			'data' => [
				'toggle' => 'collapse',
				'target' => $this->target,
			],
		]);
		return Html::tag($this->tag, $this->content, $options);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
