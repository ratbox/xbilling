<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\toastr;

use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;

class Toastr extends Widget
{
	public $options;

	public function init(): void
	{
		parent::init();
		if (!ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
	}

	public function run(): void
	{
		$options = Json::htmlEncode($this->options);
		AssetBundle::register($this->view);
		$this->view->registerJs("toastr.options = $options;");
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
