<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\validators;

class TagListValidator extends ArrayValidator
{
	public const MAX_TAGS = 32;
	public const MAX_TAG_LENGTH = 32;

	public $max = self::MAX_TAGS;

	public function init(): void
	{
		$this->splitBy = '{,+}';
		$this->rule = [NameValidator::class, 'max' => self::MAX_TAG_LENGTH];
		$this->filter = 'strlen';
		$this->unique = SORT_STRING;
		parent::init();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
