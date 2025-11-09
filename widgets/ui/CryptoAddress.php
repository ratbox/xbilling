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

class CryptoAddress extends CopyButton
{
	public $options = [
		'class' => 'text-wrap',
	];

	public function setAddress(string $address): void
	{
		$this->data = $address;
		$this->content = substr_replace($address, '<wbr>', intdiv(strlen($address), 2), 0);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
