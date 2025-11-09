<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\clicktoinsert;

use Yii;
use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class ClickToInsert extends Widget
{
	public $title = null;
	public $insert;
	public $content = null;
	public $options = null;

	public function init(): void
	{
		parent::init();
		if (isset($this->title) && !is_string($this->title)) {
			throw new InvalidConfigException('The "title" property must be a string.');
		}
		if (!is_string($this->insert)) {
			throw new InvalidConfigException('The "insert" property must be a string.');
		}
		if (isset($this->content) && !is_string($this->content)) {
			throw new InvalidConfigException('The "content" property must be a string.');
		}
		if (isset($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
	}

	public function run(): string
	{
		$title = $this->title ?? Yii::t('widgets', 'Click to insert');
		$options = [
			'title' => $title,
			'data' => [
				'insert' => $this->insert,
				'toggle' => 'tooltip',
			],
			'class' => [
				'text-nowrap text-monospace',
			],
			'style' => [
				'cursor' => 'pointer',
			],
		];
		if (isset($this->options)) {
			$options = ArrayHelper::merge($options, $this->options);
		}
		$content = $this->content ?? Html::encode($this->insert);
		AssetBundle::register($this->view);
		return Html::tag('span', $content, $options);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
