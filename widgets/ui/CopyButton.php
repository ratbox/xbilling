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
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class CopyButton extends Button
{
	public $icon = 'fa-regular fa-copy';
	public $appendIcon = true;
	public $data;
	public $title = null;

	public function init(): void
	{
		$data = $this->data;
		if (!is_string($data)) {
			throw new InvalidConfigException('The "data" property must be a string.');
		}
		if (!isset($this->content)) {
			$this->content = Html::encode($data, false);
			$this->title ??= Yii::t('widgets', 'Click to copy');
		}
		parent::init();
		$this->title ??= Yii::t('widgets', 'Click to copy');
		if (!is_string($this->title)) {
			throw new InvalidConfigException('The "title" property must be a string.');
		}
	}

	public function run(): string
	{
		$options = [
			'data' => [
				'copy' => $this->data,
				'toggle' => 'tooltip',
			],
			'title' => $this->title,
		];
		if (!empty($this->options)) {
			$options = ArrayHelper::merge($options, $this->options);
		}
		$this->options = $options;
		return parent::run();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
