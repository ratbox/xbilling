<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\billing;

use app\models\Invoice;
use Yii;
use yii\base\InvalidConfigException;
use yii\helpers\Html;

class XBillingPlan extends Plan
{
	public $id;

	public function init(): void
	{
		$id = $this->id;
		if (!is_string($id)) {
			throw new InvalidConfigException('The "id" property must be a string.');
		}
		$invoice = $this->invoice;
		$formatter = Yii::$app->formatter;
		$this->name = Html::encode(Yii::t('invoice', $id));
		$this->price = $invoice->getPrice($id);
		$this->newPrice = $invoice->getAmountMinusBalance($invoice->getPrice($id));
		$this->footer = [
/*
			Html::encode(Yii::t('invoice', 'Accounts included: {0}', Invoice::LIMITS[$id]['account_limit'])),
			Html::encode(Yii::t('invoice', '{0} per extra account', $formatter->asDollars(Invoice::EXTRA_ACCOUNT_PRICE)), false),
			Html::encode(Yii::t('invoice', 'Teams included: {0}', Invoice::LIMITS[$id]['team_limit'])),
			Html::encode(Yii::t('invoice', '{0} per extra team', $formatter->asDollars(Invoice::EXTRA_TEAM_PRICE)), false),
*/
			Html::encode(Yii::t('invoice', 'Streams included: {0}', Invoice::LIMITS[$id]['stream_limit'])),
			Html::encode(Yii::t('invoice', '{0} per extra stream', $formatter->asDollars(Invoice::EXTRA_STREAM_PRICE)), false),
/*
			Html::encode(Yii::t('invoice', 'Guest reports included: {0}', Invoice::LIMITS[$id]['stream_limit'])),
			Html::encode(Yii::t('invoice', '{0} per extra guest report', $formatter->asDollars(Invoice::EXTRA_REPORT_QUERY_PRICE)), false),
*/
			Html::encode(Yii::t('invoice', 'Click limit: {0}', Yii::t('invoice', 'unlimited'))),
		];
		parent::init();
		$this->options['data']['params']['plan'] = $id;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
