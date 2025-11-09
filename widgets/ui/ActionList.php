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

class ActionList extends Widget
{
	public $actions;

	public function init(): void
	{
		parent::init();
		if (!ArrayHelper::isIndexed($this->actions)) {
			throw new InvalidConfigException('The "actions" property must be an indexed array.');
		}
	}

	public function run(): string
	{
		$actions = implode(' ', $this->actions);
		return Html::tag('div', $actions, [
			'class' => 'actions text-xs text-uppercase font-weight-bold',
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
