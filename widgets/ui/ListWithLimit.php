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

class ListWithLimit extends Widget
{
	public $elements;
	public $maxElements;
	public $separator = ' ';

	public function run(): string
	{
		$elements = $this->elements;
		if (empty($elements)) {
			return Html::tag('span', '&ndash;', [
				'class' => 'text-light',
			]);
		}
		if (isset($this->maxElements)) {
			$elements = array_slice($elements, 0, $this->maxElements);
		}
		if (method_exists($this, 'renderElement')) {
			foreach ($elements as &$element) {
				$element = $this->renderElement($element);
			}
		}
		$more = count($this->elements) - count($elements);
		if ($more) {
			$elements[] = Html::tag('span', Html::encode("+{$more}&hellip;", false), [
				'class' => 'text-monospace text-muted',
			]);
		}
		return implode($this->separator, $elements);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
