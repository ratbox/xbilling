


CREATE TABLE `account` (
  `created_at` int(10) unsigned NOT NULL,
  `updated_at` int(10) unsigned DEFAULT NULL,
  `last_login_at` int(10) unsigned DEFAULT NULL,
  `account_id` char(36) NOT NULL,
  `referrer_id` char(36) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `email` varchar(254) NOT NULL,
  `tags` json NOT NULL,
  `notes` text NOT NULL,
  `telegram_id` bigint(20) DEFAULT NULL,
  `telegram_username` varchar(32) NOT NULL DEFAULT '',
  `password_digest` varchar(255) NOT NULL,
  `access_token` char(32) DEFAULT NULL,
  `auth_key` char(32) DEFAULT NULL,
  `plan` enum('Anti-fraud','Personal','Professional','Enterprise') DEFAULT NULL,
  `expires` int(10) unsigned DEFAULT NULL,
  `account_limit` smallint(5) unsigned DEFAULT '0',
  `team_limit` smallint(5) unsigned DEFAULT '0',
  `stream_limit` int(10) unsigned DEFAULT '3',
  `balance` decimal(10,2) NOT NULL DEFAULT '0.00',
  `language` enum('en-US','ru-RU') NOT NULL DEFAULT 'en-US',
  `timezone` varchar(255) NOT NULL DEFAULT 'UTC',
  `referral_fee` decimal(3,2) NOT NULL DEFAULT '0.10',
  PRIMARY KEY (`account_id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `access_token` (`access_token`),
  UNIQUE KEY `telegram_id` (`telegram_id`),
  KEY `referrer_id` (`referrer_id`),
  KEY `expires` (`expires`),
  CONSTRAINT `account_ibfk_1` FOREIGN KEY (`referrer_id`) REFERENCES `account` (`account_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `crypto_address` (
  `asset_type` enum('Toncoin','USDC ERC-20','USDT ERC-20','USDT TRC-20') NOT NULL,
  `xpub_name` varchar(255) NOT NULL,
  `derivation_path` varchar(255) NOT NULL,
  `address` varchar(64) NOT NULL,
  `balance` decimal(16,8) NOT NULL,
  `invoice_id` char(36) DEFAULT NULL,
  PRIMARY KEY (`asset_type`,`address`),
  KEY `invoice_id` (`invoice_id`),
  KEY `xpub_name` (`xpub_name`),
  CONSTRAINT `crypto_address_ibfk_1` FOREIGN KEY (`invoice_id`) REFERENCES `invoice` (`invoice_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `crypto_address_ibfk_2` FOREIGN KEY (`xpub_name`) REFERENCES `crypto_xpub` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `crypto_xpub` (
  `name` varchar(255) NOT NULL,
  `xpub_base58` char(112) NOT NULL,
  PRIMARY KEY (`name`),
  UNIQUE KEY `xpub_base58` (`xpub_base58`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `delegation` (
  `created_at` int(10) unsigned NOT NULL,
  `updated_at` int(10) unsigned DEFAULT NULL,
  `created_by` char(36) NOT NULL,
  `updated_by` char(36) DEFAULT NULL,
  `delegator_id` char(36) NOT NULL,
  `delegate_id` char(36) NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `permissions` json NOT NULL,
  PRIMARY KEY (`delegator_id`,`delegate_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `invoice` (
  `created_at` int(10) unsigned NOT NULL,
  `updated_at` int(10) unsigned DEFAULT NULL,
  `invoice_id` char(36) NOT NULL,
  `account_id` char(36) NOT NULL,
  `plan` enum('Anti-fraud','Personal','Professional','Enterprise') DEFAULT NULL,
  `extra_accounts` smallint(5) unsigned NOT NULL DEFAULT '0',
  `extra_teams` smallint(5) unsigned NOT NULL DEFAULT '0',
  `extra_streams` int(10) unsigned NOT NULL DEFAULT '0',
  `months` tinyint(3) unsigned DEFAULT NULL,
  `promo_code` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `adspect_amount` decimal(10,2) DEFAULT NULL,
  `from_balance` decimal(10,2) NOT NULL DEFAULT '0.00',
  `details` json DEFAULT NULL,
  `paid` int(10) unsigned DEFAULT NULL,
  `receipt` decimal(10,2) DEFAULT NULL,
  `payment_method` enum('Ethereum','Toncoin','USDC ERC-20','USDT ERC-20','USDT TRC-20') DEFAULT NULL,
  `txn_hash` char(64) DEFAULT NULL,
  PRIMARY KEY (`invoice_id`),
  KEY `account_id` (`account_id`),
  KEY `paid` (`paid`),
  KEY `promo_code` (`promo_code`),
  KEY `txn_hash` (`txn_hash`),
  CONSTRAINT `invoice_ibfk_1` FOREIGN KEY (`account_id`) REFERENCES `account` (`account_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `invoice_ibfk_2` FOREIGN KEY (`promo_code`) REFERENCES `promo` (`code`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `promo` (
  `code` varchar(255) NOT NULL,
  `account_id` char(36) DEFAULT NULL,
  `charge` int(10) unsigned DEFAULT NULL,
  `expires` int(10) unsigned DEFAULT NULL,
  `percentage` tinyint(3) unsigned DEFAULT NULL,
  `subtract` decimal(10,2) NOT NULL DEFAULT '0.00',
  PRIMARY KEY (`code`),
  KEY `account_id` (`account_id`),
  CONSTRAINT `promo_ibfk_1` FOREIGN KEY (`account_id`) REFERENCES `account` (`account_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE `promo_code` (
  `code` varchar(32) NOT NULL,
  `account_id` char(36) DEFAULT NULL,
  `valid_after` int(10) unsigned DEFAULT NULL,
  `valid_before` int(10) unsigned DEFAULT NULL,
  `uses_left` int(10) unsigned DEFAULT NULL,
  `for_adspect_plans` json DEFAULT NULL,
  `min_months` tinyint(2) unsigned DEFAULT NULL,
  `max_months` tinyint(2) unsigned DEFAULT NULL,
  `only_first` tinyint(1) NOT NULL DEFAULT '0',
  `for_purchase` enum('First','Renew') DEFAULT NULL,
  `percentage` decimal(3,2) DEFAULT NULL,
  `subtract` decimal(10,2) DEFAULT NULL,
  `is_stackable` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`code`),
  KEY `account_id` (`account_id`),
  CONSTRAINT `promo_code_ibfk_1` FOREIGN KEY (`account_id`) REFERENCES `account` (`account_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `team_account` (
  `created_at` int(10) unsigned NOT NULL,
  `updated_at` int(10) unsigned DEFAULT NULL,
  `created_by` char(36) NOT NULL,
  `updated_by` char(36) DEFAULT NULL,
  `team_id` char(36) NOT NULL,
  `account_id` char(36) NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `permissions` json NOT NULL,
  PRIMARY KEY (`team_id`,`account_id`),
  KEY `account_id` (`account_id`),
  CONSTRAINT `team_account_ibfk_1` FOREIGN KEY (`team_id`) REFERENCES `team` (`team_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `team_account_ibfk_2` FOREIGN KEY (`account_id`) REFERENCES `account` (`account_id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
