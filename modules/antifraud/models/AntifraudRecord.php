<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\antifraud\models;

use kak\clickhouse\ActiveRecord;
use kak\clickhouse\Query;

class AntifraudRecord extends ActiveRecord
{
	public static function tableName(): string
	{
		return 'antifraud_record';
	}

	public static function findRelated($id): Query
	{
		return (new Query)
			->from(['record' => self::tableName()])
			->select('related.account_id')
			->distinct()
			->innerJoin(['related' => self::tableName()], 'record.ip_address = related.ip_address')
			->where(['record.account_id' => $id]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
