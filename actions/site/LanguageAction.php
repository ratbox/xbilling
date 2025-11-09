<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\actions\site;

use app\web\Action;
use Yii;
use yii\web\Cookie;
use yii\web\Response;

class LanguageAction extends Action
{
	public $allowedMethods = ['POST'];
	public $allowGuest = true;

	public function run(string $language): Response
	{
		$account = Yii::$app->user->identity;
		if (isset($account)) {
			$account->language = $language;
			if ($account->validate()) {
				$account->save();
			}
		}
		Yii::$app->response->cookies->add(new Cookie([
			'name' => 'language',
			'value' => $language,
		]));
		$referrer = Yii::$app->request->referrer;
		if (isset($referrer)) {
			return $this->controller->redirect($referrer);
		}
		return $this->controller->goHome();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
