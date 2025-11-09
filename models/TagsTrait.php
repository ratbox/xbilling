<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\models;

trait TagsTrait
{
	public function tag(string $tag): void
	{
		$tags = $this->tags;
		$tags[] = $tag;
		$this->tags = $tags;
	}

	public function hasTag(string $tag): bool
	{
		return in_array($tag, $this->tags);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
