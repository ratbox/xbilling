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

$formatter = Yii::$app->formatter;

?>
<h4>
	<?= $name ?>
</h4>

<hr<?php if ($horizontal): ?> class="d-block d-lg-none"<?php endif ?><?php if ($promo): ?> style="border-color: #fff;"<?php endif ?>>

<div class="d-flex align-items-start">
<?php if (isset($newPrice) && $newPrice->ne($price)): ?>
	<h4>
		<?= Html::tag('del', $formatter->asDollars($price), [
			'class' => 'font-weight-light text-light',
		]) ?>
		<?= Html::tag('ins', $formatter->asDollars($newPrice), [
			'class' => 'text-primary',
		]) ?>
	</h4>
	<small class="flex-fill ml-2<?php if (!$promo): ?> text-muted<?php endif ?>">
		<?= Html::encode(Yii::t('invoice', 'for month')) ?>
	</small>
<?php else: ?>
	<h4>
		<?= $formatter->asDollars($price) ?>
	</h4>
	<small class="flex-fill ml-2<?php if (!$promo): ?> text-muted<?php endif ?>">
		<?= Html::encode(Yii::t('invoice', 'per month')) ?>
	</small>
<?php endif ?>
</div>

<?= $description ?>
