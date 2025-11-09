<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\v1\actions\account;

use app\rest\IndexAction as RestIndexAction;
use Yii;
use yii\db\ActiveQuery;

class IndexAction extends RestIndexAction
{
	protected function prepareSearchQuery(ActiveQuery $query, array $requestParams): ActiveQuery
	{
		// TODO: it seems better to override Model::find() for each particular model
		return $query->andFilterWhere(Yii::$app->user->identity->getAllAccounts()->where ?? []);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
