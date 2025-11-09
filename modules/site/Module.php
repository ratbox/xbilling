<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\site;

use Yii;
use yii\base\Module as YiiModule;

class Module extends YiiModule
{
	public $layout = 'main';

	public function init(): void
	{
		parent::init();

		Yii::$app->i18n->translations['modules/site/*'] = [
			'class' => 'yii\i18n\PhpMessageSource',
			'sourceLanguage' => 'en-US',
			'basePath' => '@app/modules/site/messages',
			'fileMap' => [
				'modules/site/faq' => 'faq.php',
				'modules/site/main' => 'main.php',
				'modules/site/site' => 'site.php',
				'modules/site/terms' => 'terms.php',
			],
		];
	}

	public static function t($category, $message, $params = [], $language = null)
	{
		return Yii::t("modules/site/{$category}", $message, $params, $language);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
