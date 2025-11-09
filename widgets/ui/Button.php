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

class Button extends Widget
{
	public $tag = 'span';
	public $icon = null;
	public $appendIcon = false;
	public $content;
	public $url;
	public $options = null;

	public function init(): void
	{
		parent::init();
		if (!is_string($this->tag)) {
			throw new InvalidConfigException('The "tag" property must be a string.');
		}
		if (isset($this->icon) && !is_string($this->icon)) {
			throw new InvalidConfigException('The "icon" property must be a string.');
		}
		if (!is_bool($this->appendIcon)) {
			throw new InvalidConfigException('The "appendIcon" property must be a boolean.');
		}
		if (isset($this->content) && !is_string($this->content)) {
			throw new InvalidConfigException('The "content" property must be a string.');
		}
		if (!isset($this->icon) && !isset($this->content)) {
			throw new InvalidConfigException('At least one of the "content" or "icon" properties must be set.');
		}
		if (isset($this->url) && !is_array($this->url) && !is_string($this->url)) {
			throw new InvalidConfigException('The "url" property must be an array or a string.');
		}
		if (isset($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
	}

	public function setText(string $text): void
	{
		$this->content = Html::encode($text, false);
	}

	public function run(): string
	{
		$html = '';
		if (isset($this->content)) {
			$html .= $this->content;
		}
		$icon = $this->icon;
		if (isset($icon)) {
			$icon = Html::tag('i', '', [
				'class' => $icon,
			]);
			if ($html === '') {
				$html = $icon;
			} elseif ($this->appendIcon) {
				$html .= '&ensp;' . $icon;
			} else {
				$html = $icon . '&ensp;' . $html;
			}
		}
		$options = [
			'class' => ['text-nowrap'],
		];
		if (isset($this->options)) {
			$options = ArrayHelper::merge($options, $this->options);
		}
		if (isset($this->url)) {
			$html = Html::a($html, $this->url, $options);
		} else {
			$html = Html::tag($this->tag, $html, $options);
		}
		return $html;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
