<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\antifraud\components;

use app\models\Account;
use app\modules\antifraud\models\AntifraudRecord;
use IPTools\IP;
use IPTools\Network;
use Yii;
use yii\base\Component;

class Antifraud extends Component
{
	public function update(Account $account): void
	{
		$ipAddress = Yii::$app->request->userIP;

		$antifraudRecord = new AntifraudRecord;
		$antifraudRecord->ip_address = $ipAddress;
		$antifraudRecord->account_id = $account->id;
		$antifraudRecord->save();

		$network = Network::parse($ipAddress);
		$network->setPrefixLength($network->ip->getVersion() === IP::IP_V4 ? 24 : 64);
		$antifraudRecord->ip_address = (string)$network->getNetwork();
		$antifraudRecord->save();

		if (!$account->hasTag('Fraud') && AntifraudRecord::countRelated($account) > 1) {
			$account->tag('Fraud');
			$account->referral_fee = '0';
			$account->save();
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
