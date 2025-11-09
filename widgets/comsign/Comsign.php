<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\comsign;

use app\models\Account;
use app\models\Stream;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\Html;

class Comsign extends Widget
{
	public $account = null;
	public $stream = null;

	public function init(): void
	{
		parent::init();
		if (isset($this->account) && !($this->account instanceof Account)) {
			throw new InvalidConfigException('The "account" property must be an instance of Account.');
		}
		if (isset($this->stream) && !($this->stream instanceof Stream)) {
			throw new InvalidConfigException('The "stream" property must be an instance of Stream.');
		}
	}

	public function run(): string
	{
		$data['lang'] = strtok(Yii::$app->language, '-_');
		if (isset($this->account)) {
			$account = $this->account;
			$data['aid'] = $account->account_id;
			$data['verify'] = Yii::$app->comsign->signString($account->account_id, $account->auth_key);
		}
		if (isset($this->stream)) {
			$stream = $this->stream;
			$data['sid'] = $stream->stream_id;
		}
		AssetBundle::register($this->view);
		return Html::tag('div', '', [
			'id' => 'root',
			'data' => $data,
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
