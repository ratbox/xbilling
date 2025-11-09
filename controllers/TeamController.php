<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\controllers;

use app\web\Controller;

class TeamController extends Controller
{
	public function actions(): array
	{
		return [
			'index' => 'app\actions\team\IndexAction',
			'members' => 'app\actions\team\MembersAction',
			'create' => [
				'class' => 'app\web\ModelCreateAction',
				'actionPermission' => 'create team',
				'modelClass' => 'app\models\Team',
			],
			'update' => [
				'class' => 'app\web\ModelUpdateAction',
				'modelClass' => 'app\models\Team',
				'modelPermission' => 'update team',
			],
			'copy' => [
				'class' => 'app\web\ModelCopyAction',
				'modelClass' => 'app\models\Team',
				'modelPermission' => 'copy team',
			],
			'delete' => [
				'class' => 'app\web\ModelDeleteAction',
				'modelClass' => 'app\models\Team',
				'modelPermission' => 'delete team',
			],
		];
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
