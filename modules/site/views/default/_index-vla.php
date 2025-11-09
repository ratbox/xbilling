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

?>
<div class="py-5">
	<h1>VLA™</h1>
	<h2>
		<?= Html::encode(Module::t('main', 'Machine learning is the heart of XBilling')) ?>
	</h2>
	<?= Html::encode(Module::t('main', 'XBilling is the only cloaker powered by true machine learning called VLA™.  Yes, it&rsquo;s a real thing, not just a marketing trick.'), false) ?>
	<div>
		<?= Html::a(Html::encode(Module::t('main', 'Read More')), ['vla'], [
			'class' => 'btn btn-primary',
		]) ?>
	</div>
</div>
