<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\integration;

use Yii;
use yii\base\InvalidConfigException;

class Facter extends BaseJsWidget
{
	public $template;
	public $jsFormat;

	public function init(): void
	{
		parent::init();
		if (!is_string($this->template)) {
			throw new InvalidConfigException('The "template" property must be a string.');
		}
		switch ($this->template) {
		case 'plain':
		case 'cloudflare':
		case 'react':
			break;
		default:
			throw new InvalidConfigException(Yii::t('stream', 'Invalid integration file template.'));
		}
		if (!is_string($this->jsFormat)) {
			throw new InvalidConfigException('The "jsFormat" property must be a string.');
		}
	}

	public function run(): string
	{
		$view = 'facter/' . $this->template;
		switch ($this->jsFormat) {
		case 'img':
			$content = Image::widget([
				'js' => $this->js,
			]);
			break;
		default:
			$content = Script::widget([
				'js' => $this->js,
				'base64' => false,
			]);
			break;
		}
		return $this->render($view, compact('content'));
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
