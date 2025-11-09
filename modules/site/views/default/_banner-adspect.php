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

$this->registerLinkTag(['rel' => 'preload', 'href' => '/img/bg/main.jpeg', 'as' => 'image']);

?>
<div class="banner banner-md" style="background-image: url(/img/bg/main.jpeg)">
	<div class="container h-100 d-flex align-items-center justify-content-center">
		<div class="text-center">
			<img src="/img/adspect-white.svg" alt="XBilling" style="max-height: 100px; max-width: 100%;">
			<h3 class="mt-3">
				<?= Html::encode(Module::t('site', 'The strongest cloaker on&nbsp;the&nbsp;market.'), false) ?>
			</h3>
		</div>
	</div>
</div>
