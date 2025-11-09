<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\roster;

use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class Roster extends Widget
{
	public $items;
	public $options = null;
	public $itemOptions = null;

	public function init(): void
	{
		parent::init();
		if (!ArrayHelper::isAssociative($this->items)) {
			throw new InvalidConfigException('The "items" property must be an associative array.');
		}
		if (isset($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
		if (isset($this->itemOptions) && !ArrayHelper::isAssociative($this->itemOptions)) {
			throw new InvalidConfigException('The "itemOptions" property must be an associative array.');
		}
	}

	public function run(): string
	{
		$view = $this->view;
		$itemOptions = $this->itemOptions ?? [];
		$html = '';
		foreach ($this->items as $name => $item) {
			if (isset($item['img'])) {
				$img = $item['img'];
				if (!is_array($img)) {
					$img = [
						'src' => $img,
					];
				}
				$view->registerLinkTag([
					'rel' => 'preload',
					'href' => $img['src'],
					'as' => 'image',
				]);
				$img['alt'] ??= $item['caption'] ?? $name;
				$img = Html::tag('img', null, $img);
				$item = Html::a($img, $item['url'], $itemOptions);
				$html .= Html::tag('div', $item, [
					'class' => 'col-6 col-sm-4 col-md-3 col-lg-2 mb-2',
				]);
			}
		}
		$options = [
			'class' => ['roster', 'row', 'justify-content-center', 'align-items-center'],
		];
		if (isset($this->options)) {
			$options = ArrayHelper::merge($options, $this->options);
		}
		AssetBundle::register($this->view);
		return Html::tag('div', $html, $options);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
