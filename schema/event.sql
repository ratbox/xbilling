CREATE TABLE tracker_event
(
	timestamp DateTime('UTC') DEFAULT now(),
	account_id LowCardinality(UUID),
	team_id LowCardinality(UUID),
	stream_id LowCardinality(UUID),
	visitor_id UInt64,
	event_type LowCardinality(String),
	transaction_id String,
	mode Enum8('Filter', 'Review', 'Money', 'Safe'),
	ip_address IPv6,
	asn UInt32,
	url String TTL timestamp + toIntervalWeek(1),
	user_agent String TTL timestamp + toIntervalWeek(1),
	referrer String TTL timestamp + toIntervalWeek(1),
	country_code LowCardinality(FixedString(2)) DEFAULT 'ZZ',
	os LowCardinality(String),
	browser LowCardinality(String),
	engine LowCardinality(String),
	languages Array(LowCardinality(String)),
	cost Decimal(18, 8),
	sub_id String,
	click_id String,
	target UInt8,
	tags Array(LowCardinality(String)),
	INDEX timestamp timestamp TYPE minmax GRANULARITY 1,
	INDEX ip_address ip_address TYPE bloom_filter GRANULARITY 2,
	INDEX asn asn TYPE set(0) GRANULARITY 1,
	INDEX country_code country_code TYPE set(0) GRANULARITY 1,
	INDEX os os TYPE set(0) GRANULARITY 1,
	INDEX browser browser TYPE set(0) GRANULARITY 1,
	INDEX engine engine TYPE set(0) GRANULARITY 1,
	INDEX languages languages TYPE bloom_filter GRANULARITY 1,
	INDEX sub_id sub_id TYPE bloom_filter GRANULARITY 1,
	INDEX click_id click_id TYPE bloom_filter GRANULARITY 2
)
ENGINE = ReplacingMergeTree
PARTITION BY toYYYYMMDD(timestamp)
ORDER BY (account_id, stream_id, visitor_id, event_type, transaction_id)
TTL timestamp + toIntervalMonth(6)
SETTINGS index_granularity = 8192
