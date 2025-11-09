<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\site\controllers;

use app\modules\site\widgets\sitemap\SiteMap;
use Yii;
use yii\helpers\Url;
use yii\web\Cookie;
use yii\web\Controller;
use yii\web\Response;

class DefaultController extends Controller
{
	public function actions(): array
	{
		return [
			'error' => 'yii\web\ErrorAction',
		];
	}

	public function actionIndex(string $section)
	{
		if (Yii::$app->language === 'ru-RU') {
			$language = 'ru';
		} else {
			$language = 'en';
		}
		return $this->redirect("/{$language}/{$section}");
	}

	public function actionSection(string $language, string $section)
	{
		if ($language === 'ru') {
			$language = 'ru-RU';
		} else {
			$language = 'en-US';
		}
		Yii::$app->language = $language;
		Yii::$app->response->cookies->add(new Cookie([
			'name' => 'language',
			'value' => $language,
		]));
		switch ($section) {
		case '':
			$section = 'index';
			/*FALLTHRU*/
		case 'faq':
		case 'terms':
			Url::remember();
			return $this->render($section);
		}
		return $this->goHome();
	}

	public function actionSitemap()
	{
		$response = Yii::$app->response;
		$response->format = Response::FORMAT_RAW;
		$response->headers->add('Content-Type', 'application/xml');
		return SiteMap::widget([
			'urls' => [
				'/'      => '1.0',
				'/faq'   => '0.7',
				'/terms' => '0.4',
			],
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
