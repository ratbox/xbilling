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

use yii\base\InvalidConfigException;
use yii\base\Widget;

/*
 * This is the base class for all widgets that render JS scripts as HTML.
 */
abstract class BaseJsWidget extends Widget
{
	public $js = '';

	public function init(): void
	{
		parent::init();
		if (!is_string($this->js)) {
			throw new InvalidConfigException('The "js" property must be a string.');
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
