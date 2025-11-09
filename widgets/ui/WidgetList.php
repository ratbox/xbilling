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

class WidgetList extends ListWithLimit
{
	public $className;
	public $property;
	public $commonConfig = [];

	public function renderElement($element): string
	{
		$config = $this->commonConfig;
		$config[$this->property] = $element;
		$className = $this->className;
		return $className::widget($config);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
