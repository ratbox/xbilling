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

use Yii;
use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class LanguageBasedLink extends Widget
{
	public $enUrl;
	public $ruUrl;
	public $content;
	public $options;

	public function init(): void
	{
		parent::init();
		if (!is_string($this->enUrl)) {
			throw new InvalidConfigException('The "enUrl" property must be a string.');
		}
		if (!is_string($this->ruUrl)) {
			throw new InvalidConfigException('The "ruUrl" property must be a string.');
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
		if (Yii::$app->language === 'ru-RU') {
			$url = $this->ruUrl;
		} else {
			$url = $this->enUrl;
		}
		$url = Yii::getAlias($url);
		$options = [
			'rel' => 'noopener noreferrer',
			'target' => '_blank',
		];
		if (!empty($this->options)) {
			$options = ArrayHelper::merge($options, $this->options);
		}
		return Html::a($this->content, $url, $options);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
