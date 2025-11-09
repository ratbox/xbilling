<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

/*
 * TODO: models\ReportRecord.php
 *
 *	- single record for both funnel and log records (combined attributes)
 *	- $record = new ReportRecord($record) - create from CH row
 *	- use attributeLabels() for column names and attributeHints() for tooltips
 *	- use getDisplay...() functions for rendering fields?
 *	- use toArray() for packing the record for DataTables display?
 */

namespace app\models;

use app\behaviors\CopyNameBehavior;
use app\behaviors\DateRangeBehavior;
use app\behaviors\GetterCacheBehavior;
use app\behaviors\OwnerBehavior;
use app\behaviors\UUIDBehavior;
use app\db\ActiveRecord;
use app\validators\ArrayValidator;
use app\validators\ASNListValidator;
use app\validators\CountryCodeListValidator;
use app\validators\DateTimeValidator;
use app\validators\IntegerValidator;
use app\validators\IPAddressListValidator;
use app\validators\LanguageTagListValidator;
use app\validators\LineSplitValidator;
use app\validators\NameValidator;
use app\validators\RangeListValidator;
use app\validators\StreamIDListValidator;
use app\validators\TeamIDListValidator;
use app\validators\TimeZoneValidator;
use app\validators\UUIDListValidator;
use app\validators\UUIDValidator;
use kak\clickhouse\Query;
use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveQuery;
use yii\helpers\Json;

class ReportQuery extends ActiveRecord
{
	public const MAX_SAVED_QUERIES = 100;

	public const MAX_GROUP_BY = 5;
	public const MAX_ACCOUNT_IDS = 64;
	public const MAX_TEAM_IDS = 64;
	public const MAX_STREAM_IDS = 64;
	public const MAX_IP_ADDRESSES = 64;
	public const MAX_AS_NUMBERS = 64;
	public const MAX_SUB_IDS = 64;
	public const MAX_CLICK_IDS = 64;

	public const MAX_FUNNEL_ROWS = 2000;
	public const MAX_LOG_ROWS = 1000;
	public const MAX_API_ROWS = 100000;

	// TODO: these constants seem redundant
	public const GROUP_BY_DATE = 'date';
	public const GROUP_BY_MONTH = 'month';
	public const GROUP_BY_ACCOUNT_ID = 'account_id';
	public const GROUP_BY_TEAM_ID = 'team_id';
	public const GROUP_BY_STREAM_ID = 'stream_id';
	public const GROUP_BY_ASN = 'asn';
	public const GROUP_BY_COUNTRY_CODE = 'country_code';
	public const GROUP_BY_OS = 'os';
	public const GROUP_BY_BROWSER = 'browser';
	public const GROUP_BY_ENGINE = 'engine';
	public const GROUP_BY_LANGUAGE = 'language';
	public const GROUP_BY_SUB_ID = 'sub_id';
	public const GROUP_BY_MODE = 'mode';
	public const GROUP_BY_TARGET = 'target';
	public const GROUP_BY_TAG = 'tag';

	// TODO: ReportRecord
	public const AGG_LABELS = [
		'clicks'        => 'Clicks',
		'uniques'       => 'Uniques',
		'fingerprints'  => 'FP',
		'money_hits'    => 'Money Hits',
		'money_uniques' => 'Money Uniques',
		'safe_hits'     => 'Safe Hits',
		'givt'          => 'GIVT',
		'sivt'          => 'SIVT',
		'mia'           => 'MIA',
		'quality'       => 'Quality',
		'expenses'      => 'Expenses',
		'conversions'   => 'Conversions',
		'cr'            => 'CR',
		'revenue'       => 'Revenue',
		'profit'        => 'Profit',
		'roi'           => 'ROI',
		'cpc'           => 'CPC / CPM',
		'cpa'           => 'CPA',
		'epl'           => 'EPL',
		'ecpm'          => 'eCPM',
	];

	// TODO: ReportRecord
	// TODO: / x% addon info in header tooltips
	public const TOOLTIPS = [
		'clicks' => 'Total number of clicks processed',
		'uniques' => 'Approximate number of unique visitors',
		'fingerprints' => 'Number of acquired JS fingerprints',
		'money_hits' => 'Number of transitions to money page',
		'money_uniques' => 'Number of unique transitions to money page',
		'safe_hits' => 'Number of transitions to safe page',
		'givt' => 'General invalid traffic: dumb bots, wrong targeting, etc.',
		'sivt' => 'Sophisticated invalid traffic: moderators and advanced bots',
		'mia' => 'Missing in action: JS fingerprints lost en route',
		'expenses' => 'Total traffic cost',
		'quality' => 'Traffic quality–percentage of transitions to money page',
		'conversions' => 'Number of conversions',
		'cr' => 'Conversion rate (conversions / clicks)',
		'revenue' => 'Gross revenue of the funnel',
		'profit' => 'Net profit (revenue − cost)',
		'roi' => 'Return on investment (profit / cost)',
		'cpc' => 'Cost per click and cost per mille',
		'cpa' => 'Cost per action (cost / conversions)',
		'epl' => 'Earn per lead (revenue / conversions)',
		'ecpm' => 'Effective cost per mille (revenue / clicks × 1000)',
	];

	public const FORMATS = [
		'expenses' => 'currency',
		'quality' => 'percent',
		'cr' => 'percent',
		'revenue' => 'currency',
		'profit' => 'currency',
		'roi' => 'percent',
		'cpc' => 'currency',
		'cpa' => 'currency',
		'epl' => 'currency',
		'ecpm' => 'currency',
	];

	public const LOG_COLUMNS = [
		'timestamp',
		'ip_address',
		'asn',
		'account_id',
		// TODO: 'team_id',
		'stream_id',
		'country_code',
		'os',
		'browser',
		'engine',
		'languages',
		'cost',
		'sub_id',
		'click_id',
		'mode',
		'sequence',
		'target',
		'tags',
	];

	public const LOG_EXPRESSIONS = [
		'timestamp'    => 'toTimeZone(timestamp, :time_zone)',
		'ip_address'   => "replaceOne(toString(ip_address), '::ffff:', '')",
		'asn'          => 'asn',
		'account_id'   => 'account_id',
		// TODO: 'team_id' => 'team_id',
		'stream_id'    => 'stream_id',
		'country_code' => 'country_code',
		'os'           => 'os',
		'browser'      => 'browser',
		'engine'       => 'engine',
		'languages'    => 'languages',
		'cost'         => 'cost',
		'sub_id'       => 'sub_id',
		'click_id'     => 'click_id',
		'mode'         => 'mode',
		'sequence'     => 'sequence',
		'target'       => 'target',
		'tags'         => 'tags',
	];

	public const FUNNEL_COLUMNS = [
		'clicks',
		'uniques',
		'fingerprints',
		'money_hits',
		'money_uniques',
		'safe_hits',
		'givt',
		'sivt',
		'mia',
		'quality',
		'expenses',
		'conversions',
		'cr',
		'revenue',
		'profit',
		'roi',
		'cpc',
		'cpa',
		'epl',
		'ecpm',
	];

	// TODO: google up other metrics
	public const FUNNEL_EXPRESSIONS = [
		'clicks'        => 'countIf(sequence = 0)',
		'uniques'       => 'uniqIf(ip_address, sequence != 255)',
		'fingerprints'  => 'countIf(sequence = 1)',
		'money_hits'    => 'countIf(sequence != 255 and target)',
		'money_uniques' => 'uniqIf(ip_address, sequence != 255 and target)',
		'safe_hits'     => 'countIf(not target and notEmpty(tags))',
		'givt'          => "countIf(mode = 'Filter' and sequence = 0 and notEmpty(tags))",
		'sivt'          => "countIf(mode = 'Filter' and sequence = 1 and not target)",
		'mia'           => 'greatest(clicks - money_hits - safe_hits, 0)',
		'quality'       => 'if(clicks = 0, 0, least(money_hits / clicks, 1))',
		'expenses'      => 'sumIf(cost, sequence = 0)',
		'conversions'   => 'countIf(sequence = 255)',
		'cr'            => 'if(clicks = 0, 0, least(conversions / clicks, 1))',
		'revenue'       => 'sumIf(cost, sequence = 255)',
		'profit'        => 'revenue - expenses',
		'roi'           => 'if(expenses = 0, 0, profit / expenses)',
		'cpc'           => 'if(clicks = 0, 0, expenses / clicks)',
		'cpm'           => 'cpc * 1000',
		'cpa'           => 'expenses / greatest(conversions, 1)',
		'epl'           => 'if(conversions = 0, 0, revenue / conversions)',
		'ecpc'          => 'if(clicks = 0, 0, revenue / clicks)',
		'ecpm'          => 'ecpc * 1000',
	];

	public $metrics;
	public $columns;

	public static function groupBy(): array
	{
		static $groupBy;

		if (empty($groupBy)) {
			$groupBy = [
				self::GROUP_BY_DATE => Yii::t('app', 'Date'),
				self::GROUP_BY_MONTH => Yii::t('app', 'Month'),
				self::GROUP_BY_ACCOUNT_ID => Yii::t('app', 'Account'),
				// TODO: self::GROUP_BY_TEAM_ID => Yii::t('app', 'Team'),
				self::GROUP_BY_STREAM_ID => Yii::t('app', 'Stream'),
				self::GROUP_BY_ASN => Yii::t('app', 'ASN'),
				self::GROUP_BY_COUNTRY_CODE => Yii::t('app', 'Country'),
				self::GROUP_BY_OS => Yii::t('app', 'OS'),
				self::GROUP_BY_BROWSER => Yii::t('app', 'Browser'),
				self::GROUP_BY_ENGINE => Yii::t('app', 'Engine'),
				self::GROUP_BY_LANGUAGE => Yii::t('app', 'Language'),
				self::GROUP_BY_SUB_ID => Yii::t('app', 'Sub ID'),
				self::GROUP_BY_MODE => Yii::t('app', 'Mode'),
				self::GROUP_BY_TARGET => Yii::t('app', 'Target page'),
				self::GROUP_BY_TAG => Yii::t('reporting', 'Block reason'),
			];
			if (!Yii::$app->user->can('view accounts')) {
				unset($groupBy[self::GROUP_BY_ACCOUNT_ID]);
			}
		}

		return $groupBy;
	}

	// TODO: rephrase "blocked"
	private const TAG_DESCRIPTIONS = [
		'DATA'    => 'JS fingerprint error',
		'SKIP'    => 'Skipped by delayed start',
		'GEO'     => 'Country mismatch',
		'NOGEO'   => 'Country not determined',
		'OS'      => 'Operating system mismatch',
		'BROWSER' => 'Browser mismatch',
		'ENGINE'  => 'Browser engine mismatch',
		'LANG'    => 'Language mismatch',
		'NOLANG'  => 'No language information',
		'NOTZ'    => 'No time zone information',
		'TZ'      => 'Time zone mismatch',
		'IPTZ'    => 'IP / time zone mismatch',
		'TIME'    => 'Out of schedule',
		'RULE'    => 'Blocked by URL rule',
		'BL'      => 'IP address in stream IP&thinsp;/&thinsp;ASN blacklist',
		'GBL'     => 'IP address in global IP&thinsp;/&thinsp;ASN blacklist',
		'WL'      => 'IP address not in any IP&thinsp;/&thinsp;ASN whitelist',
		'UABL'    => 'User agent is blacklisted',
		'UAWL'    => 'User agent is not whitelisted',
		'REF'     => 'Referrer filter match',
		'NOPAGE'  => 'Money page(s) disabled',
		'BOT'     => 'Public bot',
		'L1'      => 'Hosting&thinsp;/&thinsp;datacenter&thinsp;/&thinsp;proxy&thinsp;/&thinsp;VPN',
		'L2'      => 'Hosting&thinsp;/&thinsp;datacenter&thinsp;/&thinsp;proxy&thinsp;/&thinsp;VPN',
		'L3'      => 'Blocked by filtering level High',
		'L4'      => 'Blocked by filtering level Paranoid',
		'ORG'     => 'Blacklisted organization',
		'VLA'     => 'Blocked by VLA™ machine learning',
		'UNIQ'    => 'Click is not unique',
		'TS'      => 'No touchscreen support',
		'APP'     => 'Request from application',
		'EMBED'   => 'Frame&thinsp;/&thinsp;embed&thinsp;/&thinsp;object detected',
	];

	public function getTagDescription(string $tag): string
	{
		if ($tag === 'PAY') {
			if ($this->account->isNew()) {
				return Yii::t('tags', 'Account is in demo mode');
			}
			return Yii::t('tags', 'Subscription expired');
		}
		if (isset(self::TAG_DESCRIPTIONS[$tag])) {
			return Yii::t('tags', self::TAG_DESCRIPTIONS[$tag]);
		}
		return Yii::t('tags', 'Bot signature: {0}', $tag);
	}

	public function fields(): array
	{
		return [
			'query_id',
			'owner_id',
			'name',
			'time_zone',
			'date_from',
			'date_to',
			'group_by',
			// TODO: if has permissions to edit: 'account_id',
			// TODO: 'team_id',
			'stream_id',
			'ip_address',
			'asn',
			'country_code',
			'os',
			'browser',
			'engine',
			// TODO: 'language',
			'sub_id',
			'click_id',
			'mode',
			'target',
		];
	}

	public function formName(): string
	{
		return '';   /* for neater toArray() output */
	}

	public static function tableName(): string
	{
		return 'report_query';
	}

	public function behaviors(): array
	{
		return [
			GetterCacheBehavior::class,
			TimestampBehavior::class,
			[
				'class' => UUIDBehavior::class,
				'attribute' => 'query_id',
			],
			[
				'class' => OwnerBehavior::class,
				'attribute' => 'owner_id',
			],
			[
				'class' => DateRangeBehavior::class,
				'dateStartAttribute' => 'date_from',
				'dateEndAttribute' => 'date_to',
				'timeZoneAttribute' => 'time_zone',
			],
			CopyNameBehavior::class,
		];
	}

	public function rules(): array
	{
		return [
			['query_id', 'required', 'on' => 'report', 'when' => fn() => Yii::$app->user->isGuest],
			['query_id', UUIDValidator::class],
			['query_id', 'validateSavedQuery', 'on' => ['report', 'delete']],
			['name', 'default', 'value' => Yii::t('reporting', 'New Report Query'), 'on' => 'create'],
			['name', NameValidator::class, 'max' => 255],
			['time_zone', 'default', 'value' => fn() => $this->savedQuery->time_zone ?? Yii::$app->timeZone],
			['time_zone', TimeZoneValidator::class],
			['date_from', DateTimeValidator::class, 'timeZoneAttribute' => 'time_zone'],
			['date_to', DateTimeValidator::class, 'timeZoneAttribute' => 'time_zone', 'add' => 'PT1M'],
			['group_by', 'default', 'value' => fn() => $this->savedQuery->group_by ?? [], 'on' => 'render'],
			['group_by', RangeListValidator::class, 'range' => array_keys(self::groupBy()), 'max' => self::MAX_GROUP_BY],
			/*
			 * 'stream_id' goes before 'account_id' because its StreamIDListValidator
			 * adds streams' account IDs to 'account_id' for primary key to work better.
			 */
			['stream_id', StreamIDListValidator::class, 'max' => self::MAX_STREAM_IDS,
				'permission' => 'view stream reports', 'accountIDAttribute' => 'account_id'],
			// TODO: team_id
			//['team_id', TeamIDListValidator::class, 'max' => self::MAX_TEAM_IDS, 'permission' => 'view team reports'],
			['account_id', 'default', 'value' => Yii::$app->user->id, 'on' => 'render'],
			['account_id', UUIDListValidator::class, 'max' => self::MAX_ACCOUNT_IDS],
			['ip_address', IPAddressListValidator::class, 'max' => self::MAX_IP_ADDRESSES],
			['asn', ASNListValidator::class, 'max' => self::MAX_AS_NUMBERS],
			['country_code', CountryCodeListValidator::class],
			['os', RangeListValidator::class, 'range' => array_keys(Stream::os())],
			['browser', RangeListValidator::class, 'range' => array_keys(Stream::browsers())],
			['engine', RangeListValidator::class, 'range' => array_keys(Stream::engines())],
			// TODO: ['language', LanguageTagListValidator::class],
			['sub_id', LineSplitValidator::class, 'max' => self::MAX_SUB_IDS],
			['click_id', LineSplitValidator::class, 'max' => self::MAX_CLICK_IDS],
			['mode', RangeListValidator::class, 'range' => array_keys(Stream::modes())],
			['target', ArrayValidator::class, 'rule' => [
				IntegerValidator::class, 'min' => 0, 'max' => 255,
			], 'unique' => SORT_NUMERIC],

			['metrics', 'required', 'on' => 'report'],
			['metrics', RangeListValidator::class, 'range' => array_keys(self::FUNNEL_EXPRESSIONS)],
			['columns', 'required', 'on' => 'report'],
			['columns', RangeListValidator::class, 'range' => array_keys(self::LOG_EXPRESSIONS)],
		];
	}

	public function scenarios(): array
	{
		$filterAttributes = [
			'name',
			'time_zone',
			'date_from',
			'date_to',
			'group_by',
			// TODO: 'team_id',
			'stream_id',
			'ip_address',
			'asn',
			'country_code',
			'os',
			'browser',
			'engine',
			// TODO: 'language',
			'sub_id',
			'click_id',
			'mode',
			'target',
		];
		if (Yii::$app->user->can('view all streams')) {
			$filterAttributes[] = 'account_id';
		}
		$scenarios = [];
		$scenarios['create'] = $filterAttributes;
		$scenarios['create'][] = 'expires_at';
		$scenarios['update'] = $scenarios['create'];
		$scenarios['delete'] = $filterAttributes;
		$scenarios['report'] = $filterAttributes;
		$scenarios['report'][] = 'query_id';
		$scenarios['report'][] = 'metrics';
		$scenarios['report'][] = 'columns';
		$scenarios['render'] = $scenarios['report'];
		return $scenarios;
	}

	public function attributeLabels(): array
	{
		return [
			'expires_at' => Yii::t('app', 'Expires'),
			'query_id' => Yii::t('app', 'Saved query ID'),
			'name' => Yii::t('app', 'Query Name'),
			'time_zone' => Yii::t('app', 'Time zone'),
			'group_by' => Yii::t('app', 'Select breakdown'),
			'account_id' => Yii::t('app', 'Filter by accounts'),
			// TODO: 'team_id' => Yii::t('app', 'Filter by teams'),
			'stream_id' => Yii::t('app', 'Filter by streams'),
			'ip_address' => Yii::t('app', 'Filter by IP addresses'),
			'asn' => Yii::t('app', 'Filter by ASN'),
			'country_code' => Yii::t('app', 'Filter by countries'),
			'os' => Yii::t('app', 'Filter by OS'),
			'browser' => Yii::t('app', 'Filter by browsers'),
			'engine' => Yii::t('app', 'Filter by browser engines'),
			'language' => Yii::t('app', 'Filter by languages'),
			'sub_id' => Yii::t('app', 'Filter by sub ID'),
			'click_id' => Yii::t('app', 'Filter by click ID'),
			'mode' => Yii::t('app', 'Filter by stream mode'),
			'target' => Yii::t('app', 'Filter by target page'),
			/*
			 * Prevent Yii from capitalizing these names in API error messages.
			 */
			'metrics' => 'metrics',
			'columns' => 'columns',
		];
	}

	public function validateSavedQuery($attribute, $params): void
	{
		// TODO: support for deletion if owner
		if ($this->scenario === 'delete' && !empty($this->$attribute)) {
			$this->addError($attribute, Yii::t('reporting', 'Deletion from saved queries is not supported.'));
			return;
		}
		$savedQuery = $this->savedQuery;
		if (!isset($savedQuery) || !Yii::$app->user->can('execute report query', ['model' => $savedQuery])) {
			$this->addError($attribute, Yii::t('reporting', 'Saved query not found or is not valid.'));
		}
	}

	public function cachedGetAccount(): ActiveQuery
	{
		return $this->hasOne(Account::class, ['account_id' => 'owner_id']);
	}

	public function cachedGetSavedQuery(): ?ActiveQuery
	{
		return $this->isSavedQuery() ? null : $this->hasOne(static::class, ['query_id' => 'query_id']);
	}

	public function isSavedQuery(): bool
	{
		return !$this->isNewRecord;
	}

	public function isExpired(): bool
	{
		return isset($this->expires_at) && $this->expires_at <= time();
	}

	public function findRecords(): Query
	{
		$savedQuery = $this->savedQuery;
		/*
		 * Enforce a subset of parent query filters if needed.
		 * It prevents guests from accessing reports not meant
		 * to be displayed to them by query owner while still
		 * letting them set filters within allowed boundaries.
		 */
		if (isset($savedQuery)) {
			$query = $savedQuery->findRecords();
		} else {
			$query = ReportEvent::find()->asArray();
		}
		if (isset($this->date_from)) {
			$query->andWhere(['>=', 'timestamp', $this->date_from]);
		}
		if (isset($this->date_to)) {
			$query->andWhere(['<=', 'timestamp', $this->date_to]);
		}
		$account = $this->account;
		if (!isset($savedQuery) && !$account->can('view all streams')) {
			$query->andWhere(['account_id' => $account->account_id]);
		} elseif (!empty($this->account_id)) {
			$query->andWhere(['account_id' => $this->account_id]);
		}
/* TODO:
		if (!empty($this->team_id)) {
			$query->andWhere(['team_id' => $this->team_id]);
		}
*/
		if (!empty($this->stream_id)) {
			$query->andWhere(['stream_id' => $this->stream_id]);
		}
		if (!empty($this->ip_address)) {
			/*
			 * TODO: devise a way to check CIDRs.  CH has these functions:
			 *
			 *	- IPv4CIDRToRange(ipv4, Cidr)
			 *	- IPv6CIDRToRange(ipv6, Cidr)
			 *	- isIPAddressInRange(address, prefix)
			 *
			 * It remains to figure out how to run them on an array of arguments
			 * and how to pass that array from PHP to CH query as properly quoted.
			 * And how to make it use index!
			 *
			 * https://clickhouse.com/docs/en/sql-reference/functions/ip-address-functions/
			 */
			$query->andWhere(["replaceOne(toString(ip_address), '::ffff:', '')" => $this->ip_address]);
		}
		if (!empty($this->asn)) {
			$query->andWhere(['asn' => $this->asn]);
		}
		if (!empty($this->country_code)) {
			$query->andWhere(['country_code' => $this->country_code]);
		}
		if (!empty($this->os)) {
			$query->andWhere(['os' => $this->os]);
		}
		if (!empty($this->browser)) {
			$query->andWhere(['browser' => $this->browser]);
		}
		if (!empty($this->engine)) {
			$query->andWhere(['engine' => $this->engine]);
		}
/* TODO
		if (!empty($this->language)) {
			$query->andWhere("hasAny(language, JSONExtract(:language, 'Array(String)'))")
				->addParams([':language' => Json::encode($this->language)]);
		}
*/
		if (!empty($this->sub_id)) {
			$query->andWhere(['sub_id' => $this->sub_id]);
		}
		if (!empty($this->click_id)) {
			$query->andWhere(['click_id' => $this->click_id]);
		}
		if (!empty($this->mode)) {
			$query->andWhere(['mode' => $this->mode]);
		}
		if (!empty($this->target)) {
			$query->andWhere(['target' => $this->target]);
		}
		return $query;
	}

	public function fetchLog(): Query
	{
		$query = $this->findRecords();

		foreach ($this->columns as $column) {
			$query->addSelect([$column => self::LOG_EXPRESSIONS[$column]]);
		}

		return $query->params([':time_zone' => $this->time_zone]);
	}

	public function computeFunnel(bool $withTotals = false): Query
	{
		$query = new Query;
		$subquery = $this->findRecords()
			->select(self::FUNNEL_EXPRESSIONS);

		foreach ($this->group_by as $i => $attribute) {
			$query->addSelect($attribute);

			switch ($attribute) {
			case self::GROUP_BY_DATE:
				$subquery->addSelect([$attribute => 'toDate(timestamp, :time_zone)'])
					->addGroupBy($attribute)
					->addParams([':time_zone' => $this->time_zone]);
				break;
			case self::GROUP_BY_MONTH:
				$subquery->addSelect([$attribute => 'formatDateTime(timestamp, \'%Y-%m\', :time_zone)'])
					->addGroupBy($attribute)
					->addParams([':time_zone' => $this->time_zone]);
				break;
			case self::GROUP_BY_LANGUAGE:
				$subquery->addSelect([$attribute => 'arrayJoin(languages)'])
					->addGroupBy($attribute);
				break;
			case self::GROUP_BY_TAG:
				$subquery->addSelect([$attribute => 'arrayJoin(tags)'])
					->addGroupBy($attribute);
				break;
			default:
				$subquery->addSelect($attribute)
					->addGroupBy($attribute);
				break;
			}
		}

		$subquery->limit(self::MAX_FUNNEL_ROWS);

		if ($withTotals) {
			$subquery->withTotals();
		}

		return $query
			->addSelect($this->metrics)
			->from(['funnel' => $subquery]);
	}

	public function deleteRecords(): void
	{
		if (isset($this->savedQuery)) {
			die('Deletion from saved queries is not supported.');
		}
		if (empty($this->account_id)) {
			die('Deletion without specifying account is not supported.');
		}

		ReportEvent::deleteAll($this->findRecords()->where);
	}

	public static function map(array $condition): array
	{
		$queries = static::find()
			->select(['name', 'query_id'])
			->where($condition)
			->indexBy('query_id')
			->column();

		foreach ($queries as $id => &$name) {
			if ($name === '') {
				$name = $id;
			} else {
				$name .= ' ' . $id;
			}
		}

		return $queries;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
