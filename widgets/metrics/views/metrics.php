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
<div class="metrics row d-flex justify-content-around align-items-center text-right">
<?php foreach ($sections as $section): ?>
	<div class="<?= $sectionClass ?> mt-1">
	<?php if (isset($section['title'])): ?>
		<?= Html::tag('div', Html::encode($section['title'], false), [
			'class' => 'text-xs text-uppercase text-light',
		]) ?>
		<?= Html::tag('div', $section['value'], [
			'class' => 'text-lg text-monospace',
			'data-metrics' => $section['name'],
		]) ?>
	<?php endif ?>
	</div>
<?php endforeach ?>
</div>
