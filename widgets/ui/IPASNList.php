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

use Yii;
use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class IPASNList extends TextArea
{
	public $checkOptions = [
		'class' => 'form-text',
	];

	public function init(): void
	{
		parent::init();
		if (!empty($this->checkOptions) && !ArrayHelper::isAssociative($this->checkOptions)) {
			throw new InvalidConfigException('The "checkOptions" property must be an array.');
		}
	}

	public function run(): string
	{
		$result = parent::run();
		if ($this->hasModel()) {
			$userIP = Yii::$app->request->userIP;
			$range = $this->model->checkIPSL($this->attribute, $userIP);
			if ($range) {
				$range = (string)$range;
				if ($range === $userIP) {
					$message = Yii::t('widgets', 'Your IP address is in the list: {0}', $range);
				} else {
					$message = Yii::t('widgets', 'Your IP address {ip} is in the list: {range}', [
						'ip' => $userIP,
						'range' => $range,
					]);
				}
				$result .= Html::tag('small', $message, $this->checkOptions);
			}
		}
		return $result;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
