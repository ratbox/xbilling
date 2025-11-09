<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\site\widgets;

use app\modules\site\Module;
use yii\base\Widget;
use yii\helpers\Html;

class Terms extends Widget
{
	public $items;
	public $category = 'terms';
	public $options = [];

	public function run(): string
	{
		$items = [];
		$category = $this->category;

		foreach ($this->items as $title => $description) {
			$title = Html::tag('strong', Html::encode(Module::t($category, $title)));
			$description = Html::encode(Module::t($category, $description));
			$items[] = $title . ' ' . $description;
		}

		$options = $this->options;
		$options['encode'] = false;

		return Html::ol($items, $options);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
