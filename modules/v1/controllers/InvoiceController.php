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

use app\rest\ActiveController;
use Yii;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;

class InvoiceController extends ActiveController
{
	public $modelClass = 'app\models\Invoice';
	public $createScenario = 'create';
	public $updateScenario = 'create';

	public function actions(): array
	{
		$actions = parent::actions();
		$actions = ArrayHelper::merge($actions, [
			'create' => [
				'class' => 'app\modules\v1\actions\InvoiceCreateAction',
			],
			'update' => [
				'class' => 'app\modules\v1\actions\InvoiceUpdateAction',
			],
			'replace' => [
				'class' => 'app\modules\v1\actions\InvoiceReplaceAction',
			],
			'checkout' => 'app\modules\v1\actions\InvoiceCheckoutAction',
			'close' => 'app\modules\v1\actions\InvoiceCloseAction',
		]);
		return $actions;
	}

	public function permissions(): array
	{
		return [
			'view' => 'view invoice',
			'create' => 'create invoice',
			'update' => 'update invoice',
			'replace' => 'update invoice',
			'copy' => 'create invoice',
			'delete' => 'delete invoice',
			'checkout' => 'view invoice',
			'close' => 'close invoice',
		];
	}

	public function prepareSearchQuery(ActiveQuery $query, array $requestParams): ActiveQuery
	{
		$user = Yii::$app->user;
		if ($user->can('view others invoices') && isset($requestParams['account_id'])) {
			$id = $requestParams['account_id'];
			$query->where(['account_id' => $id]);
			if ($id !== $user->id && !$user->can('view all invoices') && $user->can('view comsign invoices')) {
				$query->andWhere(['>', 'comsign_amount', '0']);
			}
		} else {
			$query->where(['account_id' => $user->id]);
		}
		$query->andWhere(['not', ['amount' => null]]);
		return $query;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
