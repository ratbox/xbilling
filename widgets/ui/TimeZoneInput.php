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

use app\validators\TimeZoneValidator;

class TimeZoneInput extends Select2
{
	public function init(): void
	{
		$this->data = TimeZoneValidator::map();
		$this->pluginOptions = [
			'tags' => false,
			'multiple' => false,
			'allowClear' => false,
		];
		parent::init();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
