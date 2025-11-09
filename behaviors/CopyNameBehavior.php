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

use app\db\ActiveRecord;
use Yii;
use yii\base\Behavior;
use yii\base\Event;
use yii\base\InvalidConfigException;

class CopyNameBehavior extends Behavior
{
	public $attribute = 'name';

	public function init(): void
	{
		parent::init();
		if (!is_string($this->attribute)) {
			throw new InvalidConfigException('The "attribute" property must be a string.');
		}
	}

	public function events(): array
	{
		return [
			ActiveRecord::EVENT_COPY => 'setCopyName',
		];
	}

	public function setCopyName(Event $event): void
	{
		$model = $this->owner;
		$attribute = $this->attribute;
		$model->$attribute = mb_substr(Yii::t('app', 'Copy of {0}', $model->$attribute), 0, 255);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
