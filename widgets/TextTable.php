<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets;

use yii\console\widgets\Table;
use yii\helpers\ArrayHelper;

class TextTable extends Table
{
	public function setRows($rows): void
	{
		if (ArrayHelper::isAssociative($rows)) {
			foreach ($rows as $key => $value) {
				$rows[] = [$key, $value];
				unset($rows[$key]);
			}
		}
		parent::setRows($rows);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
