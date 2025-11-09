<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\behaviors\account;

use Yii;
use yii\base\Behavior;
use yii\base\InvalidConfigException;
use yii\db\BaseActiveRecord;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class NotifyChangeBehavior extends Behavior
{
	/*
	 * $attributes => [
	 *   'balance' => [
	 *     'formatter' => 'asCurrency',
	 *     'if' => fn($oldValue, $newValue) => $oldValue < $newValue,
	 *     'chat' => 'adspect',
	 *   ]
	 * ]
	 */
	public $attributes;

	public function events(): array
	{
		return [
			BaseActiveRecord::EVENT_AFTER_UPDATE => 'notifyChange',
		];
	}

	public function init(): void
	{
		parent::init();
		if (!ArrayHelper::isAssociative($this->attributes)) {
			throw new InvalidConfigException('The "attributes" property must be an associative array.');
		}
	}

	public function notifyChange($event): void
	{
		$attributes = $this->attributes;
		$account = $this->owner;
		$initiator = Yii::$app->user->identity->email ?? 'System';
		$language = Yii::$app->language;
		Yii::$app->language = 'en-US';
		$messages = [];
		foreach ($event->changedAttributes as $attribute => $oldValue) {
			if (array_key_exists($attribute, $attributes)) {
				$newValue = $account->$attribute;
				if ($newValue !== $oldValue) {
					$rules = $attributes[$attribute];
					if (isset($rules['if'])) {
						$predicate = $rules['if'];
						if (!$predicate($oldValue, $newValue)) {
							continue;
						}
					}
					if (isset($rules['formatter'])) {
						$formatter = $rules['formatter'];
						if (!is_callable($formatter)) {
							$formatter = [Yii::$app->formatter, $formatter];
						}
						$oldValue = $formatter($oldValue);
						$newValue = $formatter($newValue);
					}
					$chat = $rules['chat'] ?? 'adspect';
					$message = $messages[$chat] ??= Yii::$app->telegram->createMessage($chat)
						->printf("⚠️ %s changed %s:\n", $initiator, $account->email)
						->beginTag('blockquote');
					$message->tag('strong', Html::encode($account->getAttributeLabel($attribute), false))
						->printf(": %s → %s\n", Html::encode($oldValue, false), Html::encode($newValue, false));
				}
			}
		}
		Yii::$app->language = $language;
		foreach ($messages as $message) {
			$message->endTag('blockquote')
				->enqueue();
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
