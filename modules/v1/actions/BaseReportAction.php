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
use yii\base\Action;
use yii\base\InvalidConfigException;
use yii\web\ForbiddenHttpException;
use yii\web\Response;

abstract class BaseReportAction extends Action
{
	public $checkAccess;

	abstract public function buildQuery(ReportQuery $query): Query;

	public function init(): void
	{
		parent::init();

		if (!is_callable($this->checkAccess)) {
			throw new InvalidConfigException('The "checkAccess" property must be a callable.');
		}
	}

	protected function beforeRun(): bool
	{
		/*
		 * TODO: This is a kludge.  Figure out how to protect reporting from abuse.
		 *
		 * The issue with xxx_007_24@rambler.ru is that they run lots of reporting calls,
		 * one every second, and thus bypass the existing limit_req, but still overload
		 * ClickHouse which fails to digest all the queries quick enough.  But this case
		 * must be protected against by limit_req alone without relying on user bans.
		 * Otherwise the system stays vulnerable to other users that may do the same.
		 *
		 * - Limit to 1 request per second to reporting API globally across all users?
		 * - Limit to 1 request per minute per user?
		 *
		 * Document new limits explicitly in the docs.
		 */
		if (Yii::$app->user->identity->email === 'xxx_007_24@rambler.ru') {
			throw new ForbiddenHttpException;
		}

		call_user_func($this->checkAccess, $this->id);
		return parent::beforeRun();
	}

	public function run()
	{
		$query = new ReportQuery;
		$query->scenario = 'report';
		$query->load(Yii::$app->request->queryParams);

		$response = Yii::$app->response;

		if (!$query->validate()) {
			$response->statusCode = 400;
			return $query->errors;
		}

		$response->format = Response::FORMAT_RAW;
		$response->headers->set('Content-Type', 'application/json');

		return $this->buildQuery($query)
			->createCommand()
			->setFormat('JSONCompactEachRow')
			->execute()
			->getContent();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
