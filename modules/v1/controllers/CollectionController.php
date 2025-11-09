<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\v1\controllers;

use app\models\ReportQuery;
use app\models\Stream;
use app\rest\Controller;
use app\validators\CountryCodeListValidator;
use app\validators\LanguageTagValidator;
use app\validators\PageActionValidator;
use app\validators\TimeZoneValidator;

class CollectionController extends Controller
{
	public function behaviors(): array
	{
		$behaviors = parent::behaviors();
		$behaviors[] = [
			'class' => 'yii\filters\VerbFilter',
			'actions' => [
				'*' => ['GET'],
			],
		];
		return $behaviors;
	}

	public function actionIndex(): array
	{
		return [
			'presets',
			'os',
			'browsers',
			'engines',
			'countries',
			'languages',
			'time-zones',
			'stream-modes',
			'stream-actions',
			'query-group-by',
			'query-funnel-metrics',
			'query-log-columns',
		];
	}

	public function actionPresets(): array
	{
		return array_keys(Stream::presets());
	}

	public function actionOs(): array
	{
		return array_keys(Stream::os());
	}

	public function actionBrowsers(): array
	{
		return array_keys(Stream::browsers());
	}

	public function actionEngines(): array
	{
		return array_keys(Stream::engines());
	}

	public function actionCountries(): array
	{
		return array_keys(CountryCodeListValidator::map());
	}

	public function actionLanguages(): array
	{
		return array_keys(LanguageTagValidator::map());
	}

	public function actionTimeZones(): array
	{
		return array_keys(TimeZoneValidator::map());
	}

	public function actionStreamModes(): array
	{
		return array_keys(Stream::modes());
	}

	public function actionStreamActions(): array
	{
		return array_keys(PageActionValidator::actions());
	}

	public function actionQueryGroupBy(): array
	{
		return array_keys(ReportQuery::groupBy());
	}

	public function actionQueryFunnelMetrics(): array
	{
		return array_keys(ReportQuery::FUNNEL_EXPRESSIONS);
	}

	public function actionQueryLogColumns(): array
	{
		return array_keys(ReportQuery::LOG_EXPRESSIONS);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
