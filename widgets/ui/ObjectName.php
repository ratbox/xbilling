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

use yii\base\Widget;
use yii\helpers\Html;

class ObjectName extends Widget
{
	public $names;
	public $id;
	public $route;

	public function run(): string
	{
		$id = $this->id;
		$name = $this->names[$id] ?? null;
		if (!is_string($name)) {
			$text = Html::encode($id) . Html::img('/img/i.png', [
				'class' => 'notice',
				'style' => 'width: 12px;',
			]);
			return Html::tag('span', $text, [
				'class' => 'text-monospace text-nowrap text-muted text-xs',
				'title' => Yii::t('app', 'Deleted'),
				'data' => [
					'toggle' => 'tooltip',
					'placement' => 'right',
				],
			]);
		}
		$route = $this->route;
		$route['id'] = $id;
		return Html::a(Html::encode($name), $route, [
			'class' => 'text-monospace text-dark',
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
