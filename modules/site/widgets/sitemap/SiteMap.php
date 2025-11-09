<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\site\widgets\sitemap;

use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

class SiteMap extends Widget
{
	public $urls;

	public function init(): void
	{
		if (!ArrayHelper::isAssociative($this->urls)) {
			throw new InvalidConfigException('The "urls" property must be an associative array.');
		}

		parent::init();
	}

	public function run(): string
	{
		return $this->render('sitemap', [
			'base' => Url::base(true),
			'urls' => $this->urls,
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
