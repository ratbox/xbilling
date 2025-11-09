<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\web;

use yii\base\InvalidConfigException;

class ViewAction extends Action
{
	public $view;

	public function init(): void
	{
		parent::init();
		if (!is_string($this->view)) {
			throw new InvalidConfigException('The "view" property must be a string.');
		}
	}

	public function run()
	{
		return $this->controller->render($this->view);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
