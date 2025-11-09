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

class ObjectSummary extends Widget
{
	public $title;
	public $info;
	public $actions;
	public $tags;

	public function init(): void
	{
		parent::init();
		if (!is_string($this->title)) {
			throw new InvalidConfigException('The "title" property must be a string.');
		}
		if (isset($this->info) && !ArrayHelper::isAssociative($this->info)) {
			throw new InvalidConfigException('The "info" property must be an associative array.');
		}
		if (isset($this->actions) && !ArrayHelper::isIndexed($this->actions)) {
			throw new InvalidConfigException('The "actions" property must be an indexed array.');
		}
		if (isset($this->tags) && !ArrayHelper::isIndexed($this->tags)) {
			throw new InvalidConfigException('The "tags" property must be an indexed array.');
		}
	}

	public function run(): string
	{
		$html = $this->title;
		if (!empty($this->info)) {
			$html .= InfoList::widget(['info' => $this->info]);
		}
		if (!empty($this->actions)) {
			$html .= ActionList::widget(['actions' => $this->actions]);
		}
		if (!empty($this->tags)) {
			$html .= TagList::widget(['tags' => $this->tags]);
		}
		return $html;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
