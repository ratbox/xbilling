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

use app\helpers\Console;
use Yii;
use yii\console\Controller;

class EtherscanController extends Controller
{
	public function actionEth_gettransactionbyhash(string $txhash): void
	{
		$transaction = Yii::$app->etherscan->call('proxy', 'eth_getTransactionByHash', ['txhash' => $txhash]);
		Console::outputJson($transaction);
	}

	public function actionEth_gettransactionreceipt(string $txhash): void
	{
		$transaction = Yii::$app->etherscan->call('proxy', 'eth_getTransactionReceipt', ['txhash' => $txhash]);
		Console::outputJson($transaction);
	}

	public function actionEth_blocknumber(): void
	{
		$blockNumber = Yii::$app->etherscan->call('proxy', 'eth_blockNumber');
		Console::output($blockNumber);
	}

	public function actionEth_getblockbynumber(string $blockNumber): void
	{
		$block = Yii::$app->etherscan->call('proxy', 'eth_getBlockByNumber', [
			'tag' => $blockNumber,
			'boolean' => 'false',
		]);
		Console::outputJson($block);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
