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

use kak\clickhouse\ActiveRecord;

class ReportEvent extends ActiveRecord
{
	public const TYPE_CLICK = 0;
	public const TYPE_CONVERSION = 255;

	public const SEQUENCE_CLICK = 0;
	public const SEQUENCE_FP_SCAN = 1;

	// TODO: remove after switching to new schema
	public const SEQUENCE_CONVERSION = 255;

	public static function tableName(): string
	{
		// TODO: event_log? or maybe make a one-shot double RENAME on both tables.
		return 'event';
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
