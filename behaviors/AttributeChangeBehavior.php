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

use yii\base\Behavior;
use yii\base\Event;
use yii\db\AfterSaveEvent;
use yii\db\BaseActiveRecord;

class AttributeChangeBehavior extends Behavior
{
	private $beforeSaveCallbacks = [];
	private $afterSaveCallbacks = [];

	public function events(): array
	{
		return [
			BaseActiveRecord::EVENT_BEFORE_INSERT => 'callBeforeSaveCallbacks',
			BaseActiveRecord::EVENT_BEFORE_UPDATE => 'callBeforeSaveCallbacks',
			BaseActiveRecord::EVENT_AFTER_INSERT => 'callAfterSaveCallbacks',
			BaseActiveRecord::EVENT_AFTER_UPDATE => 'callAfterSaveCallbacks',
		];
	}

	public function beforeAttributeChange(string $attribute, callable $callback): void
	{
		$this->beforeSaveCallbacks[$attribute][] = $callback;
	}

	public function afterAttributeChange(string $attribute, callable $callback): void
	{
		$this->afterSaveCallbacks[$attribute][] = $callback;
	}

	public function callBeforeSaveCallbacks(Event $event): void
	{
		$owner = $this->owner;
		foreach ($this->beforeSaveCallbacks as $attribute => $callbacks) {
			if ($owner->isAttributeChanged($attribute)) {
				$oldValue = $owner->getOldAttribute($attribute);
				$newValue = $owner->getAttribute($attribute);
				foreach ($callbacks as $callback) {
					$callback($attribute, $oldValue, $newValue);
				}
			}
		}
	}

	public function callAfterSaveCallbacks(AfterSaveEvent $event): void
	{
		$owner = $this->owner;
		$changedAttributes = $event->changedAttributes;
		foreach ($this->afterSaveCallbacks as $attribute => $callbacks) {
			if (array_key_exists($attribute, $changedAttributes)) {
				$oldValue = $changedAttributes[$attribute];
				$newValue = $owner->getAttribute($attribute);
				foreach ($callbacks as $callback) {
					$callback($attribute, $oldValue, $newValue);
				}
			}
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
