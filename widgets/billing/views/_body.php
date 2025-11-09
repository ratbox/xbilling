<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

use yii\helpers\Html;

?>
<div class="font-weight-bold mb-3">
	<?= Html::encode(Yii::t('invoice', 'Key features')) ?>:
</div>

<div>
<?php foreach ($features as $feature): ?>
	<div class="d-flex align-items-start">
		<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor">
			<path d="M8 1.5a6.5 6.5 0 100 13 6.5 6.5 0 000-13zm0 12a5.5 5.5 0 110-11 5.5 5.5 0 010 11z"></path>
			<path d="M6.977 9.527L5.002 7.466l-.722.693 2.685 2.805 4.748-4.8-.71-.703-4.026 4.067z"></path>
		</svg>
		<?= $feature ?>
	</div>
<?php endforeach ?>
</div>

<?php if (!empty($newFeatures)): ?>
<div class="font-weight-bold<?php if (!$promo): ?> text-primary<?php endif ?>">
	<div class="text-center text-lg">+</div>
<?php foreach ($newFeatures as $feature): ?>
	<div class="d-flex align-items-start">
		<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor">
			<path d="M8 1.5a6.5 6.5 0 100 13 6.5 6.5 0 000-13zm0 12a5.5 5.5 0 110-11 5.5 5.5 0 010 11z"></path>
			<path d="M6.977 9.527L5.002 7.466l-.722.693 2.685 2.805 4.748-4.8-.71-.703-4.026 4.067z"></path>
		</svg>
		<?= $feature ?>
	</div>
<?php endforeach ?>
</div>
<?php endif ?>
