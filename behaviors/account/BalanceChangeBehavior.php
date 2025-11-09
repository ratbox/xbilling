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

use app\math\Number;
use Yii;
use yii\base\Behavior;
use yii\db\AfterSaveEvent;
use yii\db\BaseActiveRecord;

class BalanceChangeBehavior extends Behavior
{
	public function events(): array
	{
		return [
			BaseActiveRecord::EVENT_AFTER_UPDATE => 'notifyBalanceChange',
		];
	}

	public function notifyBalanceChange(AfterSaveEvent $event): void
	{
		$changedAttributes = $event->changedAttributes;
		if (array_key_exists('balance', $changedAttributes)) {
			$account = $this->owner;
			$oldBalance = new Number($changedAttributes['balance'], 2);
			$newBalance = new Number($account->balance, 2);
			$change = (clone $newBalance)->sub($oldBalance);
			if ($change->compare(0) !== 0) {
				if ($account->account_id === Yii::$app->comsign->accountId) {
					$chat = 'comsign';
				} else {
					$chat = 'adspect';
				}
				$initiator = Yii::$app->user->identity->email ?? 'System';
				Yii::$app->telegram->createMessage($chat)
					->printf("%s changed balance of %s:\n", $initiator, $account->email)
					->table([
						'rows' => [
							'Balance' => "$oldBalance → $newBalance",
							'Change' => $change->getValueWithSign(),
						],
					])
					->enqueue();
			}
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
