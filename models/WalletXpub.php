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

use app\db\ActiveRecord;
use app\validators\NameValidator;

class CryptoXpub extends ActiveRecord
{
	public static function tableName(): string
	{
		return 'crypto_xpub';
	}

	public function rules(): array
	{
		return [
			['name', 'required'],
			['name', NameValidator::class, 'min' => 1, 'max' => 255],
			['xpub_base58', 'required'],
			['xpub_base58', 'string', 'length' => 112],
			['xpub_base58', 'unique'],
		];
	}

	public function getAddresses()
	{
		return $this->hasMany(CryptoAddress::class, ['xpub_name' => 'name']);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
