<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\site\widgets\logocarousel;

use yii\bootstrap4\Carousel as Carousel;
use yii\helpers\Html;

class LogoCarousel extends Carousel
{
	public $logos;

	public function init(): void
	{
		$this->controls = false;
		$this->showIndicators = false;
		$this->options = [
			'class' => 'w-100',
		];

		$view = $this->view;

		foreach (array_chunk($this->logos, 6, true) as $chunk) {
			$content = '';

			foreach ($chunk as $logo => $width) {
				$view->registerLinkTag([
					'rel' => 'preload',
					'href' => $logo,
					'as' => 'image',
				]);
				$logo = Html::tag('img', null, [
					'src' => $logo,
					'style' => "max-width: {$width}px;",
				]);
				$content .= Html::tag('div', $logo, [
					'class' => 'col-6 col-sm-4 col-lg-2',
				]);
			}

			$content = Html::tag('div', $content, [
				'class' => 'logocarousel row justify-content-around align-items-center',
			]);

			$items[] = compact('content');
		}

		$this->items = $items;
		parent::init();

		AssetBundle::register($view);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
