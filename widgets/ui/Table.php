<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling cloud anti-fraud software.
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

class Table extends Widget
{
	public $caption = null;
	public $thead = null;
	public $tbody = null;
	public $tfoot = null;
	public $options = null;

	public function init(): void
	{
		parent::init();
		if (isset($this->caption) && !is_string($this->caption)) {
			throw new InvalidConfigException('The "caption" property must be a string.');
		}
		if (isset($this->thead) && !ArrayHelper::isIndexed($this->thead)) {
			throw new InvalidConfigException('The "thead" property must be an indexed array.');
		}
		if (isset($this->tbody) && !ArrayHelper::isIndexed($this->tbody)) {
			throw new InvalidConfigException('The "tbody" property must be an indexed array.');
		}
		if (isset($this->tfoot) && !ArrayHelper::isIndexed($this->tfoot)) {
			throw new InvalidConfigException('The "tfoot" property must be an indexed array.');
		}
		if (isset($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
	}

	public function run(): string
	{
		$innerHtml = '';
		if (isset($this->caption)) {
			$innerHtml .= static::tag('caption', $this->caption);
		}
		if (!empty($this->thead)) {
			$innerHtml .= static::renderTableHead('thead', $this->thead);
		}
		if (!empty($this->tbody)) {
			$innerHtml .= static::renderTableBody($this->tbody);
		}
		if (!empty($this->tfoot)) {
			$innerHtml .= static::renderTableHead('tfoot', $this->tfoot);
		}
		return Html::tag('table', $innerHtml, $this->options);
	}

	protected static function renderTableHead(string $tag, array $row): string
	{
		$innerHtml = static::renderTableRow('th', $row);
		return Html::tag($tag, $innerHtml);
	}

	protected static function renderTableBody(array $rows): string
	{
		$innerHtml = '';
		foreach ($rows as $row) {
			$innerHtml .= static::renderTableRow('td', $row);
		}
		return Html::tag('tbody', $innerHtml);
	}

	protected static function renderTableRow(string $tag, array $row): string
	{
		$innerHtml = '';
		foreach ($row as $column) {
			$innerHtml .= static::tag($tag, $column);
		}
		return Html::tag('tr', $innerHtml);
	}

	protected static function tag(string $tag, $arg): string
	{
		if (is_array($arg)) {
			return Html::tag($tag, ...$arg);
		} else {
			return Html::tag($tag, $arg);
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
