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
use Yii;

class ToolsController extends Controller
{
	public function behaviors(): array
	{
		return [
			'access' => [
				'class' => 'yii\filters\AccessControl',
				'rules' => [
					[
						'allow' => true,
						'actions' => ['decrypt'],
						'verbs' => ['get', 'post'],
						'roles' => ['admin'],
					],
				],
			],
		];
	}

	public function actionDecrypt(): string
	{
		$ciphertext = Yii::$app->request->post('trace');
		if (isset($ciphertext)) {
			$trace = preg_replace('{[[:space:]]+}', '', $ciphertext);
			$trace = base64_decode($trace);
			$trace = Yii::$app->security->decryptByPassword($trace, $_ENV['HMAC_SECRET']);
		} else {
			$trace = null;
		}
		return $this->render('decrypt', [
			'ciphertext' => $ciphertext,
			'trace' => $trace,
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
