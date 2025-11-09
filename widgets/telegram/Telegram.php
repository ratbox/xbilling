<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\telegram;

use Yii;
use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\Html;

class Telegram extends Widget
{
	public $url = '@support';

	public function init(): void
	{
		parent::init();
		if (!is_array($this->url) && !is_string($this->url)) {
			throw new InvalidConfigException('The "url" property must be an array or a string.');
		}
	}

	public function run(): string
	{
		AssetBundle::register($this->view);
		return Html::a($this->render('telegram'), $this->url, [
			'target' => '_blank',
			'class' => 'telegram d-none d-sm-block',
			'title' => Yii::t('layout', 'Got questions? Need help? Get support in Telegram!'),
			'data' => [
				'toggle' => 'tooltip',
				'placement' => 'left',
			],
			'rel' => 'noopener noreferrer',
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
