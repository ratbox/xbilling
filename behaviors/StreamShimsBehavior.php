<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\behaviors;

use yii\base\Behavior;

class StreamShimsBehavior extends Behavior
{
	public function setCost_parameter($value): void
	{
		if (is_string($value)) {
			if ($value !== '') {
				$this->owner->click_cost = "{p:{$value}}";
			} else {
				$this->owner->click_cost = '';
			}
		}
	}

	public function setCid_parameter($value): void
	{
		if (is_string($value)) {
			if ($value !== '') {
				$this->owner->click_id = "{p:{$value}}";
			} else {
				$this->owner->click_id = '';
			}
		}
	}

	public function setSid_parameter($value): void
	{
		if (is_string($value)) {
			if ($value !== '') {
				$this->owner->sub_id = "{p:{$value}}";
			} else {
				$this->owner->sub_id = '';
			}
		}
	}

	public function setSkipClicks($value): void
	{
		$this->owner->skip_clicks = $value;
	}

	public function setTimezone($value): void
	{
		// Ignore--no longer used.
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
