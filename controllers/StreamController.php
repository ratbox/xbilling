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

class StreamController extends Controller
{
	public function actions(): array
	{
		return [
			'index' => 'app\actions\stream\IndexAction',
			'create' => 'app\actions\stream\CreateAction',
			'update' => [
				'class' => 'app\web\ModelUpdateAction',
				'modelClass' => 'app\models\Stream',
				'modelPermission' => 'update stream',
				'scenario' => 'update',
				'view' => 'edit',
			],
			'mass-update' => [
				'class' => 'app\web\ModelMassUpdateAction',
				'modelClass' => 'app\models\Stream',
				'modelPermission' => 'update stream',
				'scenario' => 'update',
			],
			'copy' => [
				'class' => 'app\web\ModelCopyAction',
				'modelClass' => 'app\models\Stream',
				'modelPermission' => 'copy stream',
				'scenario' => 'create',
				'viewRoute' => 'stream/update',
			],
			'delete' => 'app\actions\stream\DeleteAction',
			'mass-delete' => [
				'class' => 'app\web\ModelMassDeleteAction',
				'modelClass' => 'app\models\Stream',
				'modelPermission' => 'delete stream',
			],
			'integration' => 'app\actions\stream\IntegrationAction',
			'file' => 'app\actions\stream\FileAction',
			'script' => 'app\actions\stream\ScriptAction',
			'no-action' => 'app\actions\stream\NoActionAction',
		];
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
