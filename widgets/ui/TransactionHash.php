<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\ui;

use yii\base\InvalidConfigException;
use yii\base\NotSupportedException;
use yii\base\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class TransactionHash extends Widget
{
	public $method;
	public $hash;
	public $options = null;

	public function init(): void
	{
		parent::init();
		if (!is_string($this->hash)) {
			throw new InvalidConfigException('The "hash" property must be a string.');
		}
		if (!empty($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
	}

	public static function explorerUrl(string $method, string $hash): string
	{
		if (substr($hash, 0, 2) == '0x') {
			$hash = substr($hash, 2);
		}
		switch ($method) {
		case 'USDT TRC-20':
			return 'https://tronscan.org/#/transaction/' . $hash;
		case 'USDT ERC-20':
		case 'USDC ERC-20':
		case 'Ethereum':
			return 'https://etherscan.io/tx/0x' . $hash;
		case 'Toncoin':
			return 'https://tonviewer.com/transaction/' . $hash;
		}
		throw new NotSupportedException('Unsupported payment method: ' . $method);
	}

	public function run(): string
	{
		$hash = $this->hash;
		$html = Html::encode($hash);
		$options = [
			'rel' => 'noopener noreferrer',
			'target' => '_blank',
		];
		if (isset($this->options)) {
			$options = ArrayHelper::merge($options, $this->options);
		}
		try {
			$url = self::explorerUrl($this->method, $hash);
			$html = Html::a($html, $url, $options);
		} catch (NotSupportedException $e) {
			// Ignore, display as text without hyperlink
		}
		return $html;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
