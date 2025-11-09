<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\models;

use app\db\ActiveRecord;
use app\math\Number;
use app\validators\BooleanValidator;
use app\validators\UnixTimestampValidator;
use app\validators\UUIDValidator;
use Yii;
use yii\db\ActiveQuery;

class PromoCode extends ActiveRecord
{
	public static function tableName(): string
	{
		return 'promo_code';
	}

	public function behaviors(): array
	{
		return [
			[
				'class' => 'app\behaviors\DecimalBehavior',
				'attributes' => [
					'percentage' => [
						'class' => 'app\math\Discount',
					],
					'subtract' => 2,
				],
			],
		];
	}

	public function rules(): array
	{
		return [
			['code', 'string', 'min' => 1, 'max' => 32],
			['code', 'match', 'pattern' => '/[[:alnum:]._-]+/'],
			['code', 'required'],
			['account_id', UUIDValidator::class],
			['valid_after', UnixTimestampValidator::class],
			['valid_before', UnixTimestampValidator::class],
			['uses_left', 'integer', 'min' => 0],
			['min_months', 'integer', 'min' => 0, 'max' => 12],
			['max_months', 'integer', 'min' => 0, 'max' => 12],
			['only_first', 'default', 'value' => false],
			['only_first', BooleanValidator::class],
			['for_purchase', 'in', 'range' => ['First', 'Renew']],
			['percentage', 'integer', 'min' => 0, 'max' => 100],
			['subtract', 'default', 'value' => '0'],
			['subtract', 'string'],
			['is_stackable', 'default', 'value' => false],
			['is_stackable', BooleanValidator::class],
		];
	}

	public function attributeLabels(): array
	{
		return [
			'code' => Yii::t('promocode', 'Promo Code'),
			'account_id' => Yii::t('promocode', 'Referrer'),
			'valid_after' => Yii::t('promocode', 'Valid After'),
			'valid_before' => Yii::t('promocode', 'Valid Before'),
			'uses_left' => Yii::t('promocode', 'Uses Left'),
			'min_months' => Yii::t('promocode', 'Min. Months'),
			'max_months' => Yii::t('promocode', 'Max. Months'),
			'only_first' => Yii::t('promocode', 'Only First'),
			'for_purchase' => Yii::t('promocode', 'Purchase Type'),
			'percentage' => Yii::t('promocode', 'Percentage'),
			'subtract' => Yii::t('promocode', 'Fixed Discount'),
			'is_stackable' => Yii::t('promocode', 'Stackable'),
		];
	}

	public function fields(): array
	{
		return ['code', 'percentage', 'subtract', 'is_stackable'];
	}

	public function getAccount(): ActiveQuery
	{
		return $this->hasOne(Account::class, ['account_id' => 'account_id']);
	}

	public function isValidFor(Invoice $invoice): bool
	{
		$now = time();
		if (isset($this->valid_after) && $this->valid_after > $now) {
			return false;
		}
		if (isset($this->valid_before) && $this->valid_before < $now) {
			return false;
		}
		if (isset($this->uses_left) && $this->uses_left <= 0) {
			return false;
		}
		if ($this->only_first && $invoice->account->usedPromoCodes) {
			return false;
		}
		if (isset($this->for_purchase) && $this->for_purchase !== $invoice->purchaseType) {
			return false;
		}
		return true;
	}

	public function appliesTo(Invoice $invoice): bool
	{
		if (isset($this->min_months) && $invoice->months < $this->min_months) {
			return false;
		}
		if (isset($this->max_months) && $invoice->months > $this->max_months) {
			return false;
		}
		return true;
	}

	public function apply(Number $amount): void
	{
		if (isset($this->percentage)) {
			$this->percentage->apply($amount);
		}
		if (isset($this->subtract)) {
			$amount->sub($this->subtract);
		}
		if ($amount->lt(0)) {
			$amount->set(0);
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
