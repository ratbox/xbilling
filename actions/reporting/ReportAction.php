<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\actions\reporting;

use app\models\ReportQuery;
use app\web\Action;
use app\widgets\ui\ActiveForm;
use Yii;
use yii\web\Response;

class ReportAction extends Action
{
	public $allowedMethods = ['POST'];
	public $allowGuest = true;

	public function init(): void
	{
		if (Yii::$app->user->can('delete report data')) {
			$this->allowedMethods[] = 'DELETE';
		}
		parent::init();
	}

	public function run(): array
	{
		$request = Yii::$app->request;
		$response = Yii::$app->response;
		$response->format = Response::FORMAT_JSON;
		$query = new ReportQuery;
		if ($request->isDelete) {
			$query->scenario = 'delete';
		} else {
			$query->scenario = 'report';
			$query->metrics = ReportQuery::FUNNEL_COLUMNS;
			$query->columns = ReportQuery::LOG_COLUMNS;
		}
		$query->load($request->post());
		$errors = ActiveForm::validate($query);
		if ($request->isDelete && !$query->hasErrors()) {
			$query->deleteRecords();
			$response->statusCode = 205;  // Reset Content
		}
		return $errors;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
