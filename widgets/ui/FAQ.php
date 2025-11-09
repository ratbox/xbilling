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
use yii\base\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class FAQ extends Widget
{
	public $items;

	public function init(): void
	{
		parent::init();
		if (!ArrayHelper::isIndexed($this->items)) {
			throw new InvalidConfigException('The "items" property must be an indexed array.');
		}
	}

	public function run(): string
	{
		$items = $this->items;
		foreach ($items as $i => &$entry) {
			extract($entry);
			$id = "q$i";
			$entry = Collapse::widget([
				'tag' => 'h5',
				'target' => "#$id",
				'content' => $q,
				'options' => [
					'class' => 'p-3 text-body',
				],
			]);
			$entry .= Html::tag('div', Html::tag('div', $a, ['class' => 'px-3 pb-4']), [
				'id' => $id,
				'class' => 'collapse',
			]);
		}
		return Html::ol($items, [
			'encode' => false,
			'itemOptions' => [
				'style' => 'font-size: 1rem !important',
			],
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
