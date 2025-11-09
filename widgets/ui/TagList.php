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

class TagList extends Widget
{
	public $tags;

	public function init(): void
	{
		parent::init();
		if (!ArrayHelper::isIndexed($this->tags)) {
			throw new InvalidConfigException('The "tags" property must be an indexed array.');
		}
	}

	public function run(): string
	{
		$tags = $this->tags;
		natcasesort($tags);
		foreach ($tags as &$tag) {
			$tag = Html::a('<i class="fa-solid fa-tag text-light"></i> ' . Html::encode($tag, false), null, [
				'data-search' => $tag,
			]);
		}
		return Html::tag('div', implode(' ', $tags), [
			'class' => 'tags mt-2 text-uppercase text-muted',
			'style' => 'font-size: 10px;',
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
