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
use app\validators\UUIDValidator;
use yii\db\ActiveQuery;

class CryptoAddress extends ActiveRecord
{
	public static function tableName(): string
	{
		return 'crypto_address';
	}

	public function rules(): array
	{
		return [
			['asset_type', 'required'],
			['asset_type', 'in', 'range' => ['Toncoin', 'USDC ERC-20', 'USDT ERC-20', 'USDT TRC-20']],
			['xpub_name', 'required'],
			['xpub_name', 'string', 'min' => 1, 'max' => 255],
			['derivation_path', 'required'],
			['derivation_path', 'string', 'min' => 1, 'max' => 255],
			['address', 'required'],
			['address', 'string', 'min' => 26, 'max' => 64],
			['balance', 'required'],
			['balance', 'string'],
			['invoice_id', UUIDValidator::class],
		];
	}

	public function getXpub(): ActiveQuery
	{
		return $this->hasOne(CryptoXpub::class, ['name' => 'xpub_name']);
	}

	public function getInvoice(): ActiveQuery
	{
		return $this->hasOne(Invoice::class, ['invoice_id' => 'invoice_id']);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
