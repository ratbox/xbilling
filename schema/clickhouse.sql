-- Dump created Thu, 30 Oct 2025 17:51:26 +0000

CREATE TABLE antifraud_record
(
    `timestamp` DateTime('UTC') DEFAULT now(),
    `ip_address` IPv6,
    `account_id` UUID
)
ENGINE = ReplacingMergeTree
PARTITION BY toYYYYMM(timestamp)
ORDER BY (ip_address, account_id)
SETTINGS index_granularity = 8192

CREATE TABLE event
(
    `timestamp` DateTime,
    `ip_address` IPv6 DEFAULT '::',
    `server_address` IPv6 DEFAULT '::',
    `asn` UInt32 DEFAULT 0,
    `remote_port` UInt16 DEFAULT 0,
    `account_id` UUID,
    `stream_id` UUID,
    `visitor_id` UInt64,
    `country_code` LowCardinality(FixedString(2)) DEFAULT '  ',
    `os` LowCardinality(String) DEFAULT 'Other',
    `browser` LowCardinality(String) DEFAULT 'Other',
    `engine` LowCardinality(String) DEFAULT 'Other',
    `languages` Array(LowCardinality(String)) DEFAULT [],
    `cost` Decimal(9, 4) DEFAULT 0,
    `sub_id` String DEFAULT '',
    `click_id` String DEFAULT '',
    `mode` Enum8('Filter' = 0, 'Review' = 1, 'Money' = 2, 'White' = 3),
    `sequence` UInt8,
    `target` UInt8,
    `tags` Array(LowCardinality(String)) DEFAULT [],
    INDEX timestamp timestamp TYPE minmax GRANULARITY 1,
    INDEX asn asn TYPE set(0) GRANULARITY 1,
    INDEX sub_id sub_id TYPE bloom_filter GRANULARITY 1,
    INDEX country_code country_code TYPE bloom_filter GRANULARITY 1,
    INDEX os os TYPE bloom_filter GRANULARITY 1,
    INDEX browser browser TYPE bloom_filter GRANULARITY 1,
    INDEX engine engine TYPE bloom_filter GRANULARITY 1
)
ENGINE = MergeTree
PARTITION BY toYYYYMM(timestamp)
ORDER BY (account_id, stream_id, click_id)
TTL timestamp + toIntervalMonth(6)
SETTINGS index_granularity = 8192

CREATE TABLE push_notification
(
    `timestamp` DateTime('UTC') DEFAULT now(),
    `scheduled_at` DateTime('UTC'),
    `endpoint_url` String,
    `p256dh` String,
    `auth` String,
    `account_id` LowCardinality(UUID),
    `pwa_id` LowCardinality(UUID),
    `message` String,
    `url` String,
    `icon_url` String,
    `image_url` String,
    `badge_url` String,
    `status` Enum8('New' = 1, 'Sent' = 2, 'Retry' = 3, 'Error' = 4),
    INDEX status status TYPE set(0) GRANULARITY 1
)
ENGINE = ReplacingMergeTree(timestamp)
PARTITION BY toYYYYMMDD(scheduled_at)
ORDER BY (scheduled_at, endpoint_url)
SETTINGS index_granularity = 8192

CREATE TABLE push_subscription
(
    `timestamp` DateTime('UTC') DEFAULT now(),
    `account_id` LowCardinality(UUID),
    `pwa_id` LowCardinality(UUID),
    `endpoint_url` String,
    `p256dh` String,
    `auth` String,
    `status` Enum8('Active' = 1, 'Unsubscribed' = 2),
    `ip_address` IPv6,
    `user_agent` String,
    `country_code` LowCardinality(FixedString(2)) DEFAULT 'ZZ',
    `os` LowCardinality(String),
    `browser` LowCardinality(String),
    `languages` Array(LowCardinality(String)),
    `click_id` String,
    INDEX status status TYPE set(0) GRANULARITY 1,
    INDEX ip_address ip_address TYPE bloom_filter GRANULARITY 1,
    INDEX country_code country_code TYPE set(0) GRANULARITY 1,
    INDEX os os TYPE set(0) GRANULARITY 1,
    INDEX browser browser TYPE set(0) GRANULARITY 1,
    INDEX languages languages TYPE bloom_filter GRANULARITY 1,
    INDEX click_id click_id TYPE bloom_filter GRANULARITY 2
)
ENGINE = ReplacingMergeTree(timestamp)
PARTITION BY toYYYYMM(timestamp)
ORDER BY (account_id, pwa_id, endpoint_url)
SETTINGS index_granularity = 8192
