<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\site\widgets\partners;

use yii\base\Widget;
use yii\helpers\Html;

class Partners extends Widget
{
	public $partners;
	public $shuffledPartners;

	public function init(): void
	{
		parent::init();

		AssetBundle::register($this->view);
	}

	public function run(): string
	{
		$partners = $this->shuffledPartners;

		if (YII_ENV_PROD) {
			shuffle($partners);
		}

		$partners = array_merge($this->partners, $partners);

		if (count($partners) % 2) {
			array_pop($partners);
		}

		$view = $this->view;
		$html = '';

		foreach ($partners as $partner) {
			$logo = $partner['logo'];
			$url = $partner['url'];

			$view->registerLinkTag([
				'rel' => 'preload',
				'href' => $logo,
				'as' => 'image',
			]);

			$query = parse_url($url, PHP_URL_QUERY);

			if (is_string($query) && stripos($query, 'utm') !== false) {
				$view->registerLinkTag([
					'rel' => 'preload',
					'href' => $url,
					'as' => 'image',
				]);
			}

			$html .= Html::a(Html::img($logo), $url, [
				'class' => 'col-6 col-sm-4 col-md-3 col-lg-2',
				'rel' => 'noopener noreferrer',
				'target' => '_blank',
			]);
		}

		return Html::tag('div', $html, [
			'class' => 'partners row justify-content-center align-items-center',
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
