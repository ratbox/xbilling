<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\modules\site\widgets\typewriter;

use Yii;
use yii\web\AssetBundle as YiiAssetBundle;

class AssetBundle extends YiiAssetBundle
{
	public $sourcePath = '@app/modules/site/widgets/typewriter/assets';
	public $css = [
		'styles/typewriter.css',
	];

	public function init(): void
	{
		if (Yii::$app->language === 'ru-RU') {
			$this->css[] = 'styles/typewriter.ru.css';
		} else {
			$this->css[] = 'styles/typewriter.en.css';
		}
		parent::init();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
