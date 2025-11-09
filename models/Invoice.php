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

use app\behaviors\GetterCacheBehavior;
use app\behaviors\OwnerBehavior;
use app\behaviors\UUIDBehavior;
use app\db\ActiveRecord;
use app\math\ComsignShares;
use app\math\Discount;
use app\math\FiatAmount;
use app\math\Number;
use app\math\Shares;
use app\base\PaymentException;
use app\behaviors\CheckErc20Behavior;
use app\behaviors\CheckEthereumBehavior;
use app\behaviors\CheckTrc20Behavior;
use app\validators\IntegerValidator;
use app\validators\TransactionHashValidator;
use app\widgets\ui\TransactionHash;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;

class Invoice extends ActiveRecord
{
	public const PRICES = [
		'Anti-fraud'   => '299',
		'Personal'     => '499',
		'Professional' => '999',
		'Enterprise'   => '1499',
	];
	public const LIMITS = [
		'Anti-fraud' => [
			'account_limit'      => 0,
			'team_limit'         => 0,
			'stream_limit'       => 20,
			'report_query_limit' => 0,
		],
		'Personal' => [
			'account_limit'      => 0,
			'team_limit'         => 0,
			'stream_limit'       => 50,
			'report_query_limit' => 0,
		],
		'Professional' => [
			'account_limit'      => 0,
			'team_limit'         => 0,
			'stream_limit'       => null, // TODO: 100
			'report_query_limit' => 100,  // TODO: 5
		],
		'Enterprise' => [
			'account_limit'      => 5,
			'team_limit'         => 1,
			'stream_limit'       => 500,
			'report_query_limit' => 25,
		],
	];
	public const EXTRA_ACCOUNT_PRICE = '100';
	public const EXTRA_TEAM_PRICE = '100';
	public const EXTRA_STREAM_PRICE = '1';
	public const EXTRA_STREAMS_PACKAGE = 100;
	public const EXTRA_REPORT_QUERY_PRICE = '10';
	public const PLAN_UPGRADE_MIN_DAYS = 14;

	public const COMSIGN_PRICES = [
		'Lite'     => '99',
		'Basic'    => '299',
		'Pro'      => '499',
		'Business' => '1499',
	];
	public const COMSIGN_ZIP_PRICES = [
		'Lite'     => '5',
		'Basic'    => '3',
		'Pro'      => '1.25',
		'Business' => '1',
	];
	public const COMSIGN_LIMITS = [
		'Lite'     => 20,
		'Basic'    => 100,
		'Pro'      => 400,
		'Business' => 1500,
	];

	public const PWA_PRICES = [
		'Starter'  => '49',
		'Advanced' => '99',
		'Custom'   => '299',
	];
	public const PWA_LIMITS = [
		'Starter'  => 3,
		'Advanced' => 10,
		'Custom'   => 30,
	];

	private const MAX_UNDERPAY = 5;

	public static function tableName(): string
	{
		return 'invoice';
	}

	public function formName(): string
	{
		return '';
	}

	public function init(): void
	{
		parent::init();
		$this->from_balance = '0';
		$this->details = [
			'usdt_trc20_address' => $_ENV['TRX_WALLET'],
			'usdt_erc20_address' => $_ENV['ETH_WALLET'],
			'usdc_erc20_address' => $_ENV['ETH_WALLET'],
			'eth_address' => $_ENV['ETH_WALLET'],
		];
	}

	public function behaviors(): array
	{
		return [
			GetterCacheBehavior::class,
			TimestampBehavior::class,
			[
				'class' => UUIDBehavior::class,
				'attribute' => 'invoice_id',
			],
			[
				'class' => OwnerBehavior::class,
				'attribute' => 'account_id',
			],
			CheckErc20Behavior::class,
			CheckEthereumBehavior::class,
			CheckTrc20Behavior::class,
		];
	}

	public function rules(): array
	{
		return [
			['plan', 'default', 'value' => null],
			['plan', 'in', 'range' => ['Anti-fraud', 'Personal', 'Professional']],
			['extra_streams', 'default', 'value' => 0],
			['extra_streams', IntegerValidator::class, 'min' => 0],
			['extra_streams', 'validateExtraStreams'],
			['extra_report_queries', 'default', 'value' => 0],
			['extra_report_queries', IntegerValidator::class, 'min' => 0],
			['extra_report_queries', 'validateExtraReportQueries'],
			['comsign_plan', 'default', 'value' => null],
			['comsign_plan', 'in', 'range' => ['Lite', 'Basic', 'Pro', 'Business']],
			['comsign_extra_limit', 'default', 'value' => 0],
			['comsign_extra_limit', IntegerValidator::class, 'min' => 0],
			['pwa_plan', 'default', 'value' => null],
			['pwa_plan', 'in', 'range' => ['Starter', 'Advanced', 'Custom']],
			['pwa_extra_limit', 'default', 'value' => 0],
			['pwa_extra_limit', IntegerValidator::class, 'min' => 0],
			['months', 'default', 'value' => null],
			['months', IntegerValidator::class],
			['months', 'validateMonths'],
			['promo_code', 'default', 'value' => null],
			['promo_code', 'string'],
			['promo_code', 'validatePromoCode'],
			['txn_hash', 'default', 'value' => null, 'on' => 'create'],
			['txn_hash', 'required', 'on' => ['close', 'process']],
			['txn_hash', TransactionHashValidator::class, 'methodAttribute' => 'payment_method'],
			['txn_hash', 'unique', 'message' => Yii::t('invoice', 'Invalid transaction.')],
			/*
			 * Payment method may be set by TransactionHashValidator and thereby
			 * its validation rules go after the transaction hash ones.
			 */
			['payment_method', 'default', 'value' => null, 'on' => 'create'],
			['payment_method', 'required', 'on' => ['close', 'process']],
			['payment_method', 'in', 'range' => ['Ethereum', 'USDC ERC-20', 'USDT ERC-20', 'USDT TRC-20']],
			/*
			 * Automatic payment validation must be the last validator called because
			 * it depends on the results of other validation rules.
			 */
			['txn_hash', 'checkPayment', 'on' => 'process', 'skipOnError' => true],
		];
	}

	public function scenarios(): array
	{
		return [
			self::SCENARIO_DEFAULT => [],
			'create' => [
				'plan',
				'extra_accounts',
				'extra_teams',
				'extra_streams',
				'extra_report_queries',
				'comsign_plan',
				'comsign_extra_limit',
				'pwa_plan',
				'pwa_extra_limit',
				'months',
				'promo_code',
				'txn_hash',
				'payment_method',
			],
			'process' => [
				'txn_hash',
				'payment_method',
			],
			'close' => [],
			'comsign_close' => [],
		];
	}

	public function fields(): array
	{
		$user = Yii::$app->user;
		$fields = [];
		if ($user->can('view invoice', ['model' => $this])) {
			$fields[] = 'created_at';
			$fields[] = 'updated_at';
			$fields[] = 'invoice_id';
			$fields[] = 'account_id';
			$fields[] = 'months';
			$fields['promo_code'] = 'promoCode';
			$fields[] = 'amount';
			$fields[] = 'from_balance';
			$fields[] = 'plan';
			$fields[] = 'extra_accounts';
			$fields[] = 'extra_teams';
			$fields[] = 'extra_streams';
			$fields[] = 'extra_report_queries';
			$fields[] = 'comsign_plan';
			$fields[] = 'comsign_extra_limit';
			$fields[] = 'pwa_plan';
			$fields[] = 'pwa_extra_limit';
			$fields[] = 'paid';
			if ($user->can('view invoice details')) {
				$fields[] = 'adspect_amount';
				$fields[] = 'comsign_amount';
				$fields[] = 'details';
			}
		}
		return $fields;
	}

	public function attributeLabels(): array
	{
		return [
			'created_at' => Yii::t('invoice', 'Created'),
			'updated_at' => Yii::t('invoice', 'Updated'),
			'invoice_id' => Yii::t('invoice', 'Invoice ID'),
			'account_id' => Yii::t('invoice', 'Account'),
			'from_balance' => Yii::t('invoice', 'Paid From Balance'),
			'plan' => Yii::t('invoice', 'Plan'),
			'extra_accounts' => Yii::t('invoice', 'Additional Accounts'),
			'extra_teams' => Yii::t('invoice', 'Additional Teams'),
			'extra_streams' => Yii::t('invoice', 'Additional Streams'),
			'extra_report_queries' => Yii::t('invoice', 'Additional Guest Reports'),
			'comsign_plan' => Yii::t('comsign', 'Safe Page Generator'),
			'comsign_extra_limit' => Yii::t('comsign', 'Additional safe pages'),
			'pwa_plan' => Yii::t('invoice', '{0} Plan', 'PWA'),
			'pwa_extra_limit' => Yii::t('pwa', 'Additional PWAs'),
			'months' => Yii::t('invoice', 'Subscription Term'),
			'promo_code' => Yii::t('invoice', 'Promo Code'),
			'amount' => Yii::t('invoice', 'Amount'),
			'paid' => Yii::t('invoice', 'Paid'),
			'receipt' => Yii::t('invoice', 'Received'),
			'payment_method' => Yii::t('invoice', 'Payment Method'),
			'txn_hash' => Yii::t('invoice', 'Transaction Hash'),
		];
	}

	public function getValidMonths(): array
	{
		$months = [1, 3, 6, 9, 12];
		$account = $this->account;
		$currentPrice = $this->getPrice($account->plan);
		$upgradePrice = $this->getPrice($this->plan);
		if ($upgradePrice->gt($currentPrice) && $account->remainingPlanDays >= self::PLAN_UPGRADE_MIN_DAYS) {
			array_unshift($months, 0);
		}
		return $months;
	}

	public function validateMonths($attribute, $params): void
	{
		$months = $this->$attribute;
		foreach ($this->validMonths as $closest) {
			if ($closest >= $months) {
				$this->$attribute = $closest;
				return;
			}
		}
		$this->$attribute = $closest;
	}

	public function validateExtraStreams($attribute, $params): void
	{
		$limit = self::LIMITS[$this->plan]['stream_limit'];
		if (!$this->hasErrors($attribute) && isset($limit)) {
			$extra = $this->$attribute;
			$count = $this->account->streamCount;
			if ($limit + $extra < $count) {
				$extra = $count - $limit;
			}
			$package = self::EXTRA_STREAMS_PACKAGE;
			$extra = ceil($extra / $package) * $package;
			$this->$attribute = (int)$extra;
		}
	}

	public function validateExtraReportQueries($attribute, $params): void
	{
		$limit = self::LIMITS[$this->plan]['report_query_limit'];
		if (!$this->hasErrors($attribute) && isset($limit)) {
			$extra = $this->$attribute;
			$count = $this->account->reportQueryCount;
			if ($limit + $extra < $count) {
				$extra = $count - $limit;
			}
			$this->$attribute = (int)$extra;
		}
	}

	public function validatePromoCode($attribute, $params): void
	{
		$promoCode = PromoCode::findOne($this->$attribute);
		if (isset($promoCode) && Yii::$app->user->can('apply promo code', ['promoCode' => $promoCode, 'invoice' => $this])) {
			$this->$attribute = $promoCode->code;
		} else {
			$this->addError($attribute, Yii::t('invoice', 'Promo code does not exist, has expired, or its conditions are not met.'));
		}
	}

	public function checkPayment($attribute, $params): void
	{
		$txhash = $this->$attribute;
		try {
			switch ($this->payment_method) {
			case 'USDT TRC-20':
				$this->checkUsdtTrc20Payment($txhash);
				break;
			case 'USDT ERC-20':
			case 'USDC ERC-20':
				$this->checkErc20Payment($txhash);
				break;
			case 'Ethereum':
				$this->checkEthereumPayment($txhash);
				break;
			}
		} catch (PaymentException $e) {
			$error = $e->getMessage();
			$this->addError($attribute, Yii::t('invoice', $error));
			$this->setDetail('txn_error', $error);
		}
	}

	public function afterFind(): void
	{
		parent::afterFind();
		if ($this->hasPaymentError()) {
			$this->addError('txn_hash', Yii::t('invoice', $this->paymentError));
		}
	}

	public function afterValidate(): void
	{
		parent::afterValidate();
		if ($this->isAttributeChanged('payment_method') || $this->isAttributeChanged('txn_hash')) {
			$this->removeDetail('txn_error');
		}
	}

	public function cachedGetAccount(): ActiveQuery
	{
		return $this->hasOne(Account::class, ['account_id' => 'account_id']);
	}

	public function cachedGetPromoCode(): ActiveQuery
	{
		return $this->hasOne(PromoCode::class, ['code' => 'promo_code']);
	}

	public function cachedGetPurchaseType(): string
	{
		return $this->account->getPaidInvoices()->exists() ? 'Renew' : 'First';
	}

	public function getAmountMinusBalance(Number $amount): Number
	{
		$amount = $amount->copy();
		$account = $this->account;
		if (isset($account)) {
			$amount->sub($account->balance);
			if ($amount->lt(0)) {
				$amount->set(0);
			}
		}
		return $amount;
	}

	public function getPrice(string $plan = null): FiatAmount
	{
		$price = new FiatAmount;
		$plan ??= $this->plan;
		if (isset($plan)) {
			$price->set(self::PRICES[$plan]);
		}
		return $price;
	}

	public function getPlanUpgradePrice(): array
	{
		$zero = new FiatAmount;
		$account = $this->account;
		$daysDiff = $account->remainingPlanDays;
		if ($daysDiff <= 0) {
			return [$zero, 0];  // expired
		}
		$currentPrice = $this->getPrice($account->plan);
		$upgradePrice = $this->getPrice($this->plan);
		if ($currentPrice->ge($upgradePrice)) {
			return [$zero, 0];  // downgrade
		}
		$upgradePrice->sub($currentPrice)
			->mul($daysDiff)
			->div(30)
			->round();
		return [$upgradePrice, $daysDiff];
	}

	public function getComsignPrice(): FiatAmount
	{
		$price = new FiatAmount;
		if (isset($this->comsign_plan)) {
			$price->set(self::COMSIGN_PRICES[$this->comsign_plan]);
		}
		return $price;
	}

	public function getPwaPrice(): FiatAmount
	{
		$price = new FiatAmount;
		if (isset($this->pwa_plan)) {
			$price->set(self::PWA_PRICES[$this->pwa_plan]);
		}
		return $price;
	}

	public function getComsignExtraAmount(): FiatAmount
	{
		$amount = new FiatAmount;
		$plan = $this->comsign_plan ?? $this->account->comsign_plan;
		if (isset($plan) && $this->comsign_extra_limit > 0) {
			$amount->set(self::COMSIGN_ZIP_PRICES[$plan])
				->mul($this->comsign_extra_limit);
		}
		return $amount;
	}

	public function getPwaExtraAmount(): FiatAmount
	{
		$amount = new FiatAmount;
		$plan = $this->pwa_plan ?? $this->account->pwa_plan;
		if (isset($plan) && $this->pwa_extra_limit > 0) {
			$amount->set(self::PWA_PRICES[$plan])
				->add(1)
				->div(self::PWA_LIMITS[$plan])
				->mul($this->pwa_extra_limit);
		}
		return $amount;
	}

	public function getFullAmount(): Shares
	{
		$amount = new Shares(null, 2, [
			'adspect' => $this->price
				->add($this->extra_streams)  // $1 per stream
				->mul($this->months)
				->add($this->planUpgradePrice[0])
				->round(),
			'comsign' => $this->comsignPrice
				->add($this->pwaPrice)
				->mul($this->months)
				->add($this->comsignExtraAmount)
				->add($this->pwaExtraAmount)
				->round(),
		]);
		return $amount->round();
	}

	public function getMonthsDiscount(): Discount
	{
		$discount = new Discount('0');
		$months = $this->months;
		if ($months >= 12) {
			$discount->set('0.20');
		} elseif ($months >= 9) {
			$discount->set('0.15');
		} elseif ($months >= 6) {
			$discount->set('0.10');
		} elseif ($months >= 3) {
			$discount->set('0.05');
		}
		return $discount;
	}

	public function getFinalAmount(): Shares
	{
		$amount = $this->fullAmount;
		$promoCode = $this->promoCode;
		if (isset($promoCode) && $promoCode->appliesTo($this)) {
			$promoCode->apply($amount);
		} else {
			// TODO: consider just returning null from getPromoCode() or getAppliedPromoCode()
			$this->promo_code = null;
			$this->monthsDiscount->apply($amount);
		}
		return $amount->round();
	}

	public function getSubtotals(): array
	{
		$subtotals = [];
		foreach ($this->validMonths as $months) {
			$invoice = clone $this;
			$invoice->months = $months;
			// TODO: cache in math\Expression in named variables from calculateAmount()
			$fullAmount = $invoice->fullAmount;
			$finalAmount = $invoice->getAmountMinusBalance($invoice->finalAmount)->round();
			$youSave = $fullAmount->copy()->sub($finalAmount);
			// TODO: toArray()
			$subtotal = [
				'months' => $months,
				'full_amount' => $fullAmount,
				'final_amount' => $finalAmount,
				'you_save' => $youSave,
				'discount' => $invoice->monthsDiscount,
				'promo_code' => $invoice->promoCode,
			];
			$subtotals[] = $subtotal;
		}
		return $subtotals;
	}

	public function getStatus(): string
	{
		if ($this->isFullyPaid()) {
			return 'Paid';
		} elseif ($this->isUnderpaid()) {
			return 'Underpaid';
		} elseif ($this->hasPaymentError()) {
			return 'Error';
		} elseif ($this->isProcessing()) {
			return 'Processing';
		} else {
			return 'Unpaid';
		}
	}

	public function isComplete(): bool
	{
		return isset($this->amount);
	}

	public function hasPayment(): bool
	{
		return isset($this->receipt);
	}

	public function isUnpaid(): bool
	{
		return !$this->hasPayment();
	}

	public function isProcessing(): bool
	{
		return $this->isUnpaid() && isset($this->txn_hash);
	}

	public function hasPaymentError(): bool
	{
		return $this->hasDetail('txn_error');
	}

	public function getPaymentError(): ?string
	{
		return $this->getDetail('txn_error');
	}

	public function isFullyPaid(): bool
	{
		return $this->hasPayment() && (new FiatAmount($this->receipt))
			->add(self::MAX_UNDERPAY)
			->ge($this->amount);
	}

	public function isUnderpaid(): bool
	{
		return $this->hasPayment() && !$this->isFullyPaid();
	}

	// TODO: DecimalBehavior
	public function getXBillingAmount(): FiatAmount
	{
		return new FiatAmount($this->adspect_amount);
	}

	// TODO: DecimalBehavior
	public function getComsignAmount(): FiatAmount
	{
		return new FiatAmount($this->comsign_amount);
	}

	public function isComsign(): bool
	{
		return $this->comsignAmount->gt(0);
	}

	/* {{{ Details Field */

	public function hasDetail(string $name): bool
	{
		return ArrayHelper::keyExists($name, $this->details);
	}

	public function getDetail(string $name, $default = null)
	{
		return ArrayHelper::getValue($this->details, $name, $default);
	}

	public function setDetail(string $name, $value): void
	{
		$details = $this->details;
		ArrayHelper::setValue($details, $name, $value);
		$this->details = $details;
	}

	public function removeDetail(string $name): void
	{
		$details = $this->details;
		ArrayHelper::remove($details, $name);
		$this->details = $details;
	}

	/* }}} */

	private function setAmount(string $ticker, int $decimals): void
	{
		static $prices = null;
		if (empty($prices)) {
			$prices = Yii::$app->currency->cachePrices(false);
		}
		if (isset($prices[$ticker])) {
			$price = $prices[$ticker];
			$amount = (new Number($this->amount, 8))
				->div($price)
				->round($decimals);
			$key = strtolower($ticker) . '_amount';
			$this->setDetail($key, (string)$amount);
		}
	}

	public function calculateAmount(): void
	{
		Yii::$app->db->transaction(function () {
			$account = $this->account;
			$account->credit($this->from_balance);
			$this->from_balance = '0';
			$amount = $this->finalAmount;
			if ($amount->ne(0)) {
				$this->amount = (string)$amount;
				$this->adspect_amount = (string)$amount->getShare('adspect');
				$this->comsign_amount = (string)$amount->getShare('comsign');
				$planUpgradePrice = $this->planUpgradePrice[0];
				if ($planUpgradePrice->gt(0)) {
					$this->setDetail('plan_upgrade', (string)$planUpgradePrice);
				} else {
					$this->removeDetail('plan_upgrade');
				}
				$balance = new FiatAmount($account->balance);
				/*
				 * Check if the user has enough funds on the balance.
				 * If so, deduct from the balance and close the invoice.
				 */
				if ($balance->ge($amount)) {
					$account->balance = (string)$balance->sub($amount);
					$this->from_balance = (string)$amount;
					$this->scenario = 'close';
					$this->receipt = (string)$amount;
					$this->close();
				} else {
					$amount->sub($balance);
					$account->balance = '0';
					$this->amount = (string)$amount;
					$this->from_balance = (string)$balance;
					$this->setAmount('ETH', 4);
					$this->setDetail('usdt_amount', (string)$amount);
					$this->setDetail('usdc_amount', (string)$amount);
					$this->save();
				}
			} else {
				$this->amount = null;
				$this->save();
			}
			$account->save();
		});
	}

	public function process(): void
	{
		$this->scenario = 'process';
		if ($this->validate() && isset($this->receipt)) {
			$this->close();
		} elseif ($this->hasPaymentError()) {
			$this->save(false /* ignore errors */);
			throw new PaymentException($this->paymentError);
		}
	}

	// TODO: this must be done implicitly in beforeSave()
	public function close(): void
	{
		if (isset($this->paid)) {
			return;  // already paid
		}

		// TODO: SELECT FOR UPDATE: https://mihaly4.ru/select-for-update-v-yii2
		Yii::$app->db->transaction(function () {
			$account = $this->account;
			$this->receipt ??= $this->amount;
			$amount = new FiatAmount($this->amount);
			$comsignAmount = new ComsignShares($this->comsignAmount, 2);
			$received = new Shares($this->receipt, 2, [
				'adspect' => $this->adspectAmount,
				'comsign' => $comsignAmount->copy(),
			]);
			$underpaid = $amount->copy()->sub($received);

			if ($underpaid->le(self::MAX_UNDERPAY)) {
				if ($underpaid->lt(0)) {  // overpaid
					$this->receipt = (string)$amount;
				}
				$months = $this->months;
				if (isset($this->plan)) {
					$account->plan = $this->plan;
					Yii::configure($account, self::LIMITS[$this->plan]);
					if ($months > 0) {
						$account->extend('expires', "+$months months");
					}
				}
				if (isset($account->account_limit)) {
					$account->account_limit += $this->extra_accounts;
				}
				if (isset($account->team_limit)) {
					$account->team_limit += $this->extra_teams;
				}
				if (isset($account->stream_limit)) {
					$account->stream_limit += $this->extra_streams;
				}
				if (isset($account->report_query_limit)) {
					$account->report_query_limit += $this->extra_report_queries;
				}
				if (isset($this->comsign_plan) && $months > 0) {
					$this->setDetail('comsign_plan_was', $account->comsign_plan); // XXX
					$this->setDetail('comsign_limit_was', $account->comsign_limit); // XXX
					$account->comsign_plan = $this->comsign_plan;
					$account->comsign_limit = self::COMSIGN_LIMITS[$this->comsign_plan] * $months;
					$account->extend('expires_comsign', "+$months months");
				}
				if (isset($account->comsign_limit) && $this->comsign_extra_limit > 0) {
					$account->comsign_limit += $this->comsign_extra_limit;
				}
				if (isset($this->pwa_plan) && $months > 0) {
					$account->pwa_plan = $this->pwa_plan;
					$account->pwa_limit = self::PWA_LIMITS[$this->pwa_plan];
					$account->extend('pwa_expires', "+$months months");
				}
				if (isset($account->pwa_limit) && $this->pwa_extra_limit > 0) {
					$account->pwa_limit += $this->pwa_extra_limit;
				}
				$promoCode = $this->promoCode;
				if (isset($promoCode->account_id)) {
					$account->referrer_id = $promoCode->account_id;
				}
				$referrer = $account->referrer;
				if (isset($referrer)) {
					$referralFee = $this->adspectAmount->mul($referrer->referral_fee);
					$referrer->credit($referralFee);
					$referrer->save();
				}
			} else {
				$account->credit($this->from_balance);
				$account->credit($received);
				$this->from_balance = '0';
			}

			$this->paid = time();
			$this->removeDetail('txn_error');
			$this->save(false /* implied validated */);
			$account->save();

			if ($this->scenario !== 'comsign_close') {
				/* {{{ Report to XBilling in Telegram */

				$message = Yii::$app->telegram->createMessage();
				if ($this->scenario !== 'process') {
					$message->beginTag('b')
						->printf("⚠️ Invoice closed manually by %s!\n", Yii::$app->user->identity->email ?? 'guest')
						->endTag('b');
				}
				$totalToday = Yii::$app->db->createCommand('SELECT SUM(adspect_amount) FROM invoice WHERE paid >= :since;')
					->bindValue(':since', strtotime('today'))
					->queryScalar();
				$message->printf('%s paid invoice ', $account->email)
					->tag('code', $this->invoice_id)
					->table([
						'rows' => array_filter([
							'Plan'     => $this->plan,
							'Months'   => $this->months ?: 'Upgrade',
							'Method'   => $this->payment_method,
							'Received' => $received,
							'XBilling'  => $received->getShare('adspect'),
							'C. Our'   => $received->getShare('comsign')->getShare('adspect'),
							'C. Their' => $received->getShare('comsign')->getShare('comsign'),
							'∑ Today'  => $totalToday,
						]),
					]);
				if (isset($this->payment_method, $this->txn_hash)) {
					$message->text(TransactionHash::explorerUrl($this->payment_method, $this->txn_hash));
				}
				$message->enqueue();

				/* }}} */
			}
			if ($this->isFullyPaid() && $this->isComsign()) {
				/* {{{ Report to Comsign in Telegram */

				$comsignCredit = $comsignAmount->getShare('comsign');
				if ($this->scenario === 'comsign_close') {
					$comsignCredit->sub($received);
				}
				$comsignBalance = Yii::$app->comsign->credit((string)$comsignCredit);
				$message = Yii::$app->telegram->createMessage('comsign')
					->printf('%s paid invoice ', $account->email)
					->tag('code', $this->invoice_id)
					->table([
						'rows' => array_filter([
							'Plan'     => $this->comsign_plan,
							'Months'   => $this->months,
							'Received' => $this->scenario === 'comsign_close' ? (string)$received : (string)$comsignCredit,
							'Via'      => $this->scenario === 'comsign_close' ? 'Comsign' : 'XBilling',
							'Balance'  => $comsignBalance,
						]),
					])
					->enqueue();

				/* }}} */
			}
		});
	}

	public function delete()
	{
		return Yii::$app->db->transaction(function () {
			$fromBalance = new FiatAmount($this->from_balance);
			if ($this->isUnpaid() && $fromBalance->ne(0)) {
				$account = $this->account;
				$account->credit($fromBalance);
				$account->save();
			}
			return parent::delete();
		});
	}
}

/*
 * vim: ts=4 sw=4 noet fdm=marker
 */
