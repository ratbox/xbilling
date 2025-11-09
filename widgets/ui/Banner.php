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

class Banner extends Widget
{
	public $bgImage = null;
	public $content;
	public $options = null;

	public function init(): void
	{
		parent::init();
		if (isset($this->bgImage) || !is_string($this->bgImage)) {
			throw new InvalidConfigException('The "bgImage" property must be a string.');
		}
		if (!is_string($this->content)) {
			throw new InvalidConfigException('The "content" property must be a string.');
		}
		if (isset($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
	}

	public function run(): string
	{
		$options = [
			'class' => ['banner'],
		];
		$bgImage = $this->bgImage;
		if (isset($bgImage)) {
			$this->view->registerLinkTag([
				'rel' => 'preload',
				'href' => $bgImage,
				'as' => 'image',
			]);
			$options['style']['background-image'] = "url($bgImage)";
		}
		if (isset($this->options)) {
			$options = ArrayHelper::merge($options, $this->options);
		}
		return Html::tag('div', $this->content, $options);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
