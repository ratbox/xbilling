<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

use app\widgets\ui\Button;
use yii\helpers\Html;

$class = $promo ? 'bg-white' : 'btn-primary';

?>
<?php if (!empty($warnings)): ?>
<div class="mb-3 font-weight-bold text-danger">
<?php foreach ($warnings as $warning): ?>
	<div class="d-flex align-items-start">
		<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor">
			<path d="M8 1.5a6.5 6.5 0 100 13 6.5 6.5 0 000-13zm0 12a5.5 5.5 0 110-11 5.5 5.5 0 010 11z"></path>
			<path d="M8.572 6.253H6.607v1h.965v3.812H6.397v1h3.35v-1H8.572V6.253zM8.49 4.032H7.235v1.255H8.49V4.032z"></path>
		</svg>
		<?= $warning ?>
	</div>
<?php endforeach ?>
</div>
<?php endif ?>

<?= Html::ul($footer, [
	'encode' => false,
	'class' => 'list-unstyled font-weight-bold',
]) ?>

<?php if ($enabled): ?>
<?= Button::widget([
	'icon' => 'fa-solid fa-cart-shopping',
	'text' => Yii::t('invoice', 'Purchase This Plan'),
	'options' => [
		'class' => "btn $class btn-block",
	],
]) ?>
<?php else: ?>
<?= Button::widget([
	'icon' => 'fa-solid fa-ban',
	'text' => Yii::t('invoice', 'Plan Unavailable'),
	'options' => [
		'class' => "btn $class btn-block disabled",
	],
]) ?>
<?php endif ?>
