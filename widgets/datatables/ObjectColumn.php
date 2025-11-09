<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\datatables;

use yii\base\Widget;
use yii\helpers\Html;

class ObjectColumn extends Widget
{
	public $names;
	public $id;
	public $route;
	public $options;

	public function run()
	{
		$id = $this->id;
		$name = $this->names[$id] ?? null;

		if (!is_string($name)) {
			return [
				'display' => Html::tag('s', Html::encode($id), [
					'class' => 'text-monospace text-xs text-light',
				]);
				'sort' => $id,
				'filter' => $id,
			];
		}

		$route = $this->route;
		$route['id'] = $id;

		return [
			'display' => Html::a(Html::encode($name), $route, $this->options),
			'sort' => $name,
			'filter' => "{$id} {$name}",
		];
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
