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

class Preload extends Widget
{
	public $urls;

	public function init(): void
	{
		parent::init();
		if (empty($this->urls) || !ArrayHelper::isIndexed($this->urls)) {
			throw new InvalidConfigException('The "urls" property must be an indexed array.');
		}
	}

	public function run()
	{
		$view = $this->view;
		$view->registerMetaTag([
			'name' => 'referrer',
			'content' => 'no-referrer',
		]);
		foreach ($this->urls as $url) {
			$view->registerLinkTag([
				'rel' => 'preload',
				'href' => $url,
				'as' => 'image',
			]);
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
