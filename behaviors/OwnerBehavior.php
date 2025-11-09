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
use yii\base\InvalidConfigException;
use yii\behaviors\AttributeBehavior;
use yii\db\BaseActiveRecord;

class OwnerBehavior extends AttributeBehavior
{
	public $attribute;

	public function init(): void
	{
		if (!is_string($this->attribute)) {
			throw new InvalidConfigException('The "attribute" property must be a string.');
		}
		$this->attributes = [
			BaseActiveRecord::EVENT_INIT => $this->attribute,
		];
		parent::init();
	}

	protected function getValue($event): ?string
	{
		return Yii::$app->user->id;
	}

	public function isOwn(): bool
	{
		$attribute = $this->attribute;
		$id = $this->owner->$attribute;
		return isset($id) && $id === Yii::$app->user->id;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
