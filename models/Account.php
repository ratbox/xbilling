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
use app\helpers\Url;
use app\math\Number;
use app\validators\BooleanValidator;
use app\validators\IntegerValidator;
use app\validators\NotesValidator;
use app\validators\TagListValidator;
use app\validators\TelegramUsernameValidator;
use app\validators\TimeZoneValidator;
use app\validators\UnixTimestampValidator;
use app\validators\UUIDValidator;
use app\web\IdentityInterface;
use app\web\User;
use app\widgets\ui\Docs;
use app\widgets\ui\LanguageBasedLink;
use Yii;
use yii\db\ActiveQuery;
use yii\swiftmailer\Message;
use yii\web\Response;

class Account extends ActiveRecord implements IdentityInterface
{
	use account\IdentityTrait;
	use TagsTrait;

	public const REFERRAL_FEE = '0.10';

	public static function tableName(): string
	{
		return 'account';
	}

	public function init(): void
	{
		parent::init();
		$this->on(User::EVENT_AFTER_LOGIN, function ($event) {
			$this->scenario = self::SCENARIO_DEFAULT;
			$countryCode = Yii::$app->geoip2->lookupCountryCode(Yii::$app->request->userIP);
			$this->tag($countryCode ?? 'NOGEO');
			$this->last_login_at = time();
			$this->save();
		});
	}

	public function setDefaultValues(): void
	{
		parent::setDefaultValues();
		$this->generateAuthKey();
		$this->generateAccessToken();
	}

	public function behaviors(): array
	{
		return [
			'app\behaviors\AttributeCacheBehavior',
			'app\behaviors\AttributeChangeBehavior',
			'app\behaviors\AssignRoleBehavior',
			'yii\behaviors\TimestampBehavior',
			[
				'class' => 'app\behaviors\UUIDBehavior',
				'attribute' => 'account_id',
			],
			'app\behaviors\account\PasswordBehavior',
			[
				'class' => 'app\behaviors\account\NotifyChangeBehavior',
				'attributes' => [
					'plan' => [
						'formatter' => fn($plan) => $plan ?? 'Demo',
					],
					'expires_at' => [
						'formatter' => 'asSubscription',
					],
					'product_limit' => [
						'formatter' => 'asLimit',
					],
					'invoice_limit' => [
						'formatter' => 'asLimit',
					],
				],
			],
		];
	}

	public function rules(): array
	{
		return [
			['referrer_id', 'default', 'value' => null],
			['referrer_id', UUIDValidator::class],
			['referrer_id', 'exist', 'targetAttribute' => 'account_id', 'on' => ['create', 'update']],
			['email', 'required', 'on' => ['signup', 'create', 'recover']],
			['email', 'email'],
			// FIXME: remove this check, simply send recovery email
			['email', 'unique', 'on' => ['signup', 'create', 'update'],
				'message' => Yii::t('account', 'This e-mail is already registered.'),
			],
			// FIXME: remove this check, simply send recovery email
			['email', 'exist', 'on' => 'recover',
				'message' => Yii::t('account', 'Account does not exist.'),
			],
			['tags', 'default', 'value' => []],
			['tags', TagListValidator::class, 'max' => null],
			['notes', 'default', 'value' => ''],
			['notes', NotesValidator::class],
			['telegram_username', 'default', 'value' => ''],
			['telegram_username', TelegramUsernameValidator::class],
			['plan', 'default', 'value' => null],
			['plan', 'in', 'range' => ['Anti-fraud', 'Personal', 'Professional']],
			['expires_at', 'default', 'value' => null],
			['expires_at', UnixTimestampValidator::class],
			['balance', 'string'],
			['language', 'default', 'value' => Yii::$app->language],
			['language', 'in', 'range' => ['en-US', 'ru-RU']],
			['time_zone', 'default', 'value' => Yii::$app->timeZone],
			['time_zone', TimeZoneValidator::class],
			['product_limit', IntegerValidator::class, 'min' => 0],
			['invoice_limit', IntegerValidator::class, 'min' => 0],
			['referral_fee', 'default', 'value' => self::REFERRAL_FEE],
			['referral_fee', 'double'],
			[['new_password1', 'new_password2'], 'required', 'on' => ['create', 'signup', 'password']],
			[['new_password1', 'new_password2'], 'default', 'value' => null],
			[['new_password1', 'new_password2'], 'validateNewPassword', 'skipOnEmpty' => false],
			['current_password', 'validateCurrentPassword', 'skipOnEmpty' => false, 'on' => 'update'],
		];
	}

	public function scenarios(): array
	{
		$user = Yii::$app->user;
		$scenarios = parent::scenarios();
		$scenarios = [
			static::SCENARIO_DEFAULT => $scenarios[parent::SCENARIO_DEFAULT],
			'signup' => [
				'email',
				'telegram_username',
				'language',
				'time_zone',
				'new_password1',
				'new_password2',
			],
			'recover' => [
				'email',
			],
			'password' => [
				'new_password1',
				'new_password2',
			],
			'update' => [],
		];
		if ($user->can('update profile', ['model' => $this])) {
			$scenarios['update'][] = 'telegram_username';
			$scenarios['update'][] = 'language';
			$scenarios['update'][] = 'time_zone';
		}
		if ($user->can('update account email', ['model' => $this])) {
			$scenarios['update'][] = 'email';
			$scenarios['update'][] = 'tags';
			$scenarios['update'][] = 'notes';
		}
		if ($user->can('update account status', ['model' => $this])) {
			$scenarios['update'][] = 'referrer_id';
		}
		if ($user->can('update account balance', ['model' => $this])) {
			$scenarios['update'][] = 'balance';
		}
		if ($user->can('update account plan', ['model' => $this])) {
			$scenarios['update'][] = 'plan';
			$scenarios['update'][] = 'expires_at';
			$scenarios['update'][] = 'product_limit';
			$scenarios['update'][] = 'invoice_limit';
		}
		if ($this->isNewRecord || $user->can('update account password', ['model' => $this])) {
			if (isset($this->password_digest) && !$user->can('reset account password', ['model' => $this])) {
				$scenarios['update'][] = 'current_password';
			}
			$scenarios['update'][] = 'new_password1';
			$scenarios['update'][] = 'new_password2';
		}
		$scenarios['create'] = $scenarios['update'];
		$scenarios['create'][] = 'email';
		return $scenarios;
	}

	public function attributeLabels(): array
	{
		return [
			'created_at' => Yii::t('account', 'Created'),
			'updated_at' => Yii::t('account', 'Updated'),
			'last_login_at' => Yii::t('account', 'Last Login'),
			'account_id' => Yii::t('account', 'Account ID'),
			'referrer_id' => Yii::t('account', 'Referrer'),
			'email' => Yii::t('account', 'E-mail'),
			'tags' => Yii::t('account', 'Tags'),
			'notes' => Yii::t('account', 'Notes'),
			'telegram_id' => 'Telegram User ID',
			'telegram_username' => 'Telegram',
			'access_token' => Yii::t('account', 'API Key'),
			'plan' => Yii::t('account', 'Plan'),
			'expires_at' => Yii::t('account', 'Expires'),
			'balance' => Yii::t('account', 'Balance'),
			'language' => Yii::t('account', 'Language'),
			'time_zone' => Yii::t('account', 'Time Zone'),
			'product_limit' => Yii::t('account', 'Account Limit'),
			'invoice_limit' => Yii::t('account', 'Team Limit'),
			'recovery_url' => Yii::t('account', 'Recovery URL'),
			'referrer' => Yii::t('account', 'Referrer'),
			'authorization' => Yii::t('account', 'Authorization Header'),
			'current_password' => Yii::t('account', 'Current Password'),
			'new_password1' => Yii::t('account', 'Set New Password'),
			'new_password2' => Yii::t('account', 'Repeat Password'),
			'postback_url' => Yii::t('account', 'S2S Postback URL'),
			'referral_url' => Yii::t('account', 'Referral URL'),
			'blacklist' => Yii::t('account', 'IP/ASN Blacklist'),
			'whitelist' => Yii::t('account', 'IP/ASN Whitelist'),
			'streams' => Yii::t('account', 'Streams'),
			'invoices' => Yii::t('account', 'Invoices'),
			'lastPayment' => Yii::t('account', 'Last Payment'),
		];
	}

	public function attributeHints(): array
	{
		$hints = [
			'account_id' => Yii::t('account', 'Account ID is the unique identifier of your account.  It is used to integrate XBilling with {binom} and may also be used to log into clients area.', [
				'binom' => Docs::widget([
					'uri' => 'binom.html',
					'content' => Yii::t('account', 'Binom tracker'),
				]),
			]),
			'email' => Yii::t('account', 'Your e-mail address is used to log into your account, as well as to reset its password if you forget it.'),
			'tags' => Yii::t('account', 'Add mnemonic tags for easy search and visual distinction.'),
			'notes' => Yii::t('account', 'Use this field to write down any notes you may want to save.'),
			'telegram_username' => Yii::t('account', 'This ID may be used to contact you in case of emergency.'),
			'referrer_id' => Yii::t('account', 'This account will receive future referral fees.'),
			'access_token' => Yii::t('account', 'Use this API key to authenticate with {api} or integrate XBilling with {binom}.', [
				'api' => Docs::widget([
					'uri' => 'api.html',
					'content' => 'XBilling API',
				]),
				'binom' => Docs::widget([
					'uri' => 'binom.html',
					'content' => Yii::t('account', 'Binom tracker'),
				]),
			]),
			'language' => Yii::t('account', 'Language of the clients area.'),
			'time_zone' => Yii::t('account', 'This time zone will be used for reporting by default.'),
			'balance' => Yii::t('account', 'Account balance may be used to purchase subscription and safe pages.'),
			'plan' => Yii::t('account', 'Current {0} plan of the account.', 'XBilling'),
			'expires_at' => Yii::t('account', 'Clear the field to make it never expire.'),
			'product_limit' => Yii::t('account', 'Maximum number of accounts allowed.'),
			'invoice_limit' => Yii::t('account', 'Maximum number of teams allowed.'),

			'authorization' => Yii::t('account', 'This string is the pre-encoded API key ready for use for {api} authentication via the {authorization}.', [
				'api' => Docs::widget([
					'uri' => 'api.html',
					'content' => 'XBilling API',
				]),
				'authorization' => LanguageBasedLink::widget([
					'enUrl' => 'https://developer.mozilla.org/en-US/docs/Web/HTTP/Headers/Authorization',
					'ruUrl' => 'https://developer.mozilla.org/ru/docs/Web/HTTP/Headers/Authorization',
					'content' => Yii::t('account', 'Authorization header'),
				]),
			]),
			'recovery_url' => Yii::t('account', 'Use this URL to change account password without logging in.'),
			'postback_url' => Yii::t('account', 'Use this URL in CPA affiliate programs to transmit conversions via the S2S postback mechanism.'),
			'referral_url' => Yii::t('account', 'Every new client who signs up by this URL will become your referral.'),
			'current_password' => Yii::t('account', 'Enter your current password if you want to change it.'),
			'new_password1' => Yii::t('account', 'Passwords must contain at least 8 characters.'),
			'new_password2' => Yii::t('account', 'Repeat your new password to confirm it.'),
		];
		if (!Yii::$app->user->can('update account email', ['model' => $this])) {
			// TODO: encode + link to support chat in Telegram
			$hints['email'] .= '<br>' . Yii::t('account', 'Please contact us if you want to change your e-mail address.');
		}
		return $hints;
	}

	public function fields(): array
	{
		$fields = [
			'account_id',
			'email',
			'telegram_id',
			'telegram_username',
			'language',
			'time_zone',
			'balance',
			'plan';
			'expires_at',
			'product_limit',
			'invoice_limit',
			'referral_url',
		];
		$user = Yii::$app->user;
		if ($user->can('reset account password', ['model' => $this])) {
			$fields[] = 'recovery_url';
		}
		return $fields;
	}

	public function isNew(): bool
	{
		return !isset($this->plan);
	}

	public function getReferrer(): ActiveQuery
	{
		return $this->hasOne(static::class, ['account_id' => 'referrer_id']);
	}

	public function getReferrals(): ActiveQuery
	{
		return $this->hasMany(static::class, ['referrer_id' => 'account_id']);
	}

	public function getAllAccounts(): ActiveQuery
	{
		$accounts = static::find();
		if (!$this->can('view accounts')) {
			$accounts->where(['account_id' => $this->account_id]);
		}
		return $accounts;
	}

	public function getAllTeams(): ActiveQuery
	{
		$teams = Team::find();
		if (!$this->can('view all teams')) {
			$teams->where(['account_id' => $this->account_id]);
		}
		return $teams;
	}

	public function getTeams(): ActiveQuery
	{
		return $this->hasMany(Team::class, ['account_id' => 'account_id']);
	}

	public function getTeamCount(): int
	{
		return (int)$this->getTeams()->count();
	}

	public function getAllStreams(): ActiveQuery
	{
		$streams = Stream::find();
		if (!$this->can('view all streams')) {
			$streams->where(['account_id' => $this->account_id]);
		}
		return $streams;
	}

	public function getStreams(): ActiveQuery
	{
		return $this->hasMany(Stream::class, ['account_id' => 'account_id']);
	}

	public function getStreamCount(): int
	{
		return (int)$this->getStreams()->count();
	}

	public function getAllReportQueries(): ActiveQuery
	{
		$queries = ReportQuery::find();
		if (!$this->can('view all report queries')) {
			$queries->where(['owner_id' => $this->account_id]);
		}
		return $queries;
	}

	public function getReportQueries(): ActiveQuery
	{
		return $this->hasMany(ReportQuery::class, ['owner_id' => 'account_id']);
	}

	public function getReportQueryCount(): int
	{
		return (int)$this->getReportQueries()->count();
	}

	public function getAllInvoices(): ActiveQuery
	{
		$invoices = Invoice::find();
		if (!$this->can('view others invoices')) {
			$invoices->where(['account_id' => $this->account_id]);
		}
		if (!$this->can('view invoice details')) {
			$invoices->andWhere(['not', ['amount' => null]]);
		}
		return $invoices;
	}

	public function getInvoices(): ActiveQuery
	{
		return $this->hasMany(Invoice::class, ['account_id' => 'account_id']);
	}

	public function getPaidInvoices(): ActiveQuery
	{
		return $this->hasMany(Invoice::class, ['account_id' => 'account_id'])
			->andWhere(['not', ['paid' => null]]);
	}

	public function getUnpaidInvoice(): ActiveQuery
	{
		return $this->hasOne(Invoice::class, ['account_id' => 'account_id'])
			->andWhere(['paid' => null])
			->orderBy(['updated_at' => SORT_DESC]);
	}

	public function getInvoice(): Invoice
	{
		$invoice = $this->unpaidInvoice;
		if (!isset($invoice)) {
			$invoice = new Invoice;
			$invoice->account_id = $this->account_id;
			if ($this->plan === 'Professional') {
				$invoice->plan = $this->plan;
			}
			$invoice->save();
		}
		return $invoice;
	}

	public function getUsedPromoCodes(): int
	{
		return (int)$this->getPaidInvoices()
			->andWhere(['not', ['promo_code' => null]])
			->count();
	}

	public function getLastPayment()
	{
		$user = Yii::$app->user;
		$lastPayment = null;
		if ($user->can('view all invoices')) {
			$lastPayment = $this->getInvoices();
		}
		if (isset($lastPayment)) {
			$lastPayment = $lastPayment
				->select('MAX(paid)')
				->andWhere(['not', ['plan' => null]])
				->andWhere(['not', ['paid' => null]])
				->scalar();
		}
		return $lastPayment;
	}

	public function getRecovery_url(): string
	{
		$token = Yii::$app->security->hashData($this->email, $this->auth_key);
		return Url::to(['@clients/password', 'token' => $token]);
	}

	public function getTelegram_url(): ?string
	{
		return strlen($this->telegram) ? 'https://t.me/' . $this->telegram : null;
	}

	public function getAuthorization(): string
	{
		return 'Basic ' . base64_encode($this->access_token . ':');
	}

	public function expiresSoon(string $attribute = 'expires_at', string $soon = '+7 days'): bool
	{
		$expires = $this->$attribute;
		return isset($expires) && $expires <= strtotime($soon);
	}

	public function isExpired(string $attribute = 'expires_at'): bool
	{
		$expires = $this->$attribute;
		return isset($expires) && $expires <= time();
	}

	public function getRemainingPlanDays(): int
	{
		$expires = $this->expires;
		if (!isset($expires)) {
			return 0;
		}
		return (int)ceil(($expires - time()) / 24 / 60 / 60);
	}

	public function getReferral_url(): string
	{
		return Url::to(['@clients/signup', 'referrer_id' => $this->account_id]);
	}

	public function composeMessage(string $view, string $subject, array $params = []): Message
	{
		$oldLanguage = Yii::$app->language;
		Yii::$app->language = $this->language;
		$params['account'] = $this;
		$message = Yii::$app->mailer->compose($view, $params)
			->setTo($this->email)
			->setSubject($subject);
		Yii::$app->language = $oldLanguage;
		return $message;
	}

	public function extend($attribute, $period): void
	{
		$expires = $this->getAttribute($attribute);
		if (isset($expires)) {
			$this->setAttribute($attribute, strtotime($period, max($expires, time())));
		}
	}

	public static function map(array $condition = []): array
	{
		return static::find()
			->select(['email', 'account_id'])
			->where($condition)
			->indexBy('account_id')
			->column();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
