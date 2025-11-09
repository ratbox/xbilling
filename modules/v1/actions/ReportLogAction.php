<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\v1\actions;

use app\models\ReportQuery;
use kak\clickhouse\Query;
use Yii;

class ReportLogAction extends BaseReportAction
{
	public function buildQuery(ReportQuery $query): Query
	{
		return $query->fetchLog()
			->orderBy([
				'timestamp' => SORT_ASC,
				'sequence' => SORT_ASC,
			])
			->limit(ReportQuery::MAX_API_ROWS);
	}

	public function run()
	{
		// TODO: separate scenarios for funnel and log
		$params = Yii::$app->request->queryParams;
		$params['metrics'] = ReportQuery::FUNNEL_COLUMNS;
		Yii::$app->request->queryParams = $params;

		return parent::run();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
