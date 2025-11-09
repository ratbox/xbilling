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

use app\helpers\IP;
use Yii;
use yii\base\Widget;
use yii\helpers\Html;

class IPAddress extends Widget
{
	public $ip;

	public function run(): string
	{
		$ip = $this->ip;
		$html = Html::a($ip, "https://ipinfo.io/$ip", [
			'class' => 'text-nowrap text-monospace text-reset' . (IP::isV4($ip) ? '' : ' text-xs'),
			'target' => '_blank',
			'rel' => 'noopener noreferrer',
		]);
		if ($ip === Yii::$app->request->userIP) {
			$html .= '&ensp;' . Html::tag('b', Yii::t('reporting', 'you'), [
				'class' => 'text-xs colored',
			]);
			$html = Html::tag('span', $html, [
				'class' => 'text-nowrap',
			]);
		}
		return $html;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
