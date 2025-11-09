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

use yii\base\InvalidConfigException;

class Docs extends LanguageBasedLink
{
	public $uri = '';

	public function init(): void
	{
		$uri = $this->uri;
		if (!is_string($uri)) {
			throw new InvalidConfigException('The "uri" property must be a string.');
		}
		$this->enUrl = "@docs/en/latest/$uri";
		$this->ruUrl = "@docs/ru/latest/$uri";
		parent::init();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
