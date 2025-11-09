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

use yii\base\Widget;
use yii\helpers\Html;

// TODO
class FacebookPixel extends Widget
{
	public $url;

	public function run(): string
	{
		$script = '';
		$script1 = Html::script($script);
		$script2 = Html::script($this->render('fbpixel'));
		return $script1 . "\n" . $script2;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
