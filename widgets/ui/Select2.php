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

use kartik\select2\Select2 as KartikSelect2;
use Yii;

class Select2 extends KartikSelect2
{
	public $size = self::SMALL;
	public $pluginLoading = false;

	public function init(): void
	{
		$this->language = Yii::$app->language;
		parent::init();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
