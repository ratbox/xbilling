<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\commands;

use app\models\PromoCode;
use Yii;
use yii\console\Controller;
use yii\console\widgets\Table;

class PromoCodeController extends Controller
{
	public function actionIndex(array $codes = null)
	{
		$promoCodes = PromoCode::find();
		if (isset($codes)) {
			$promoCodes->where(['code' => $codes]);
		}
		$promoCodes = $promoCodes->all();
		foreach ($promoCodes as &$promoCode) {
			$promoCode = [
				$promoCode->code,
				$promoCode->account->email ?? 'None',
				$promoCode->expires ? Yii::$app->formatter->asDate($promoCode->expires) : '∞',
				$promoCode->charge ?? '∞',
				Yii::$app->formatter->asPercent($promoCode->percentage / 100),
				(double)$promoCode->subtract ? Yii::$app->formatter->asCurrency($promoCode->subtract) : 'No',
			];
		}
		echo Table::widget([
			'headers' => ['Promo Code', 'Owner', 'Expires', 'Charge', 'Percentage', 'Subtract'],
			'rows' => $promoCodes,
		]);
	}

	public function actionSet(string $code, int $percentage, string $expires = null, string $account = null)
	{
		$promoCode = PromoCode::findOne($code) ?? new PromoCode(compact('code'));
		$promoCode->percentage = $percentage;
		if (isset($expires)) {
			$promoCode->expires = strtotime($expires);
		}
		if (isset($account)) {
			$promoCode->account_id = $account;
		}
		$promoCode->save();
	}

	public function actionExpire(...$code)
	{
		PromoCode::updateAll(['expires' => time()], compact('code'));
	}

	public function actionDelete(...$code)
	{
		PromoCode::deleteAll(compact('code'));
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
