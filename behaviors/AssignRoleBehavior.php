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

use Yii;
use yii\base\Behavior;
use yii\db\ActiveRecord;

class AssignRoleBehavior extends Behavior
{
	public function events(): array
	{
		return [
			ActiveRecord::EVENT_AFTER_FIND => 'assignRole',
			ActiveRecord::EVENT_AFTER_INSERT => 'assignRole',
			ActiveRecord::EVENT_AFTER_REFRESH => 'assignRole',
			ActiveRecord::EVENT_AFTER_UPDATE => 'assignRole',
		];
	}

	public function assignRole(): void
	{
		Yii::$app->authManager->assignRole($this->owner);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
