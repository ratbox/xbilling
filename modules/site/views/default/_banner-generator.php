<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

use app\modules\site\Module;
use yii\helpers\Html;

$this->registerLinkTag(['rel' => 'preload', 'href' => '/img/bg/wordpress.jpeg', 'as' => 'image']);

?>
<div class="banner banner-md" style="background-image: url(/img/bg/wordpress.jpeg)">
	<div class="container h-100 d-flex align-items-center justify-content-center">
		<div class="text-center">
			<h1>
				<?= Html::encode(Module::t('site', 'Safe Page Generator'), false) ?>
			</h1>
			<h3 class="mt-3">
				<?= Html::encode(Module::t('site', 'Generate safe pages automatically.  No&nbsp;manual work involved.'), false) ?>
			</h3>
		</div>
	</div>
</div>
