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
use yii\base\Widget;
use yii\helpers\Html;

class DateTime extends Widget
{
	public $time;
	public $class = 'text-monospace text-nowrap';

	public function run(): string
	{
		if (!isset($this->time)) {
			return Html::tag('span', '&ndash;', [
				'class' => 'text-monospace',
			]);
		}
		$html = Html::tag('div', Html::encode(Yii::$app->formatter->asDatetime($this->time)), [
			'class' => $this->class,
		]);
		$html .= Html::tag('div', Html::encode(Yii::$app->formatter->asRelativeTime($this->time)), [
			'class' => 'text-xs text-nowrap text-light',
		]);
		return $html;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
