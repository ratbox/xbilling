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

$class = $promo ? 'bg-white' : 'btn-primary';

?>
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
