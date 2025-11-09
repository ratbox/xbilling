<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\site\widgets\typewriter;

use yii\base\Widget;
use yii\helpers\Html;

class Typewriter extends Widget
{
	public function init(): void
	{
		parent::init();
		AssetBundle::register($this->view);
	}

	public function run(): string
	{
		return Html::tag('span', '', [
			'class' => 'typewriter',
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
