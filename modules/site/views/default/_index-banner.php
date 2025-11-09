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
use app\modules\site\widgets\typewriter\Typewriter;
use yii\helpers\Html;

?>
<div class="py-5">
	<div class="container">
		<div class="py-5">
			<h1 class="title title-first">
				<?= Html::encode(Module::t('main', 'The&nbsp;Strongest Cloaker'), false) ?>
			</h1>
			<h2 class="title title-second text-primary">
				<?= Html::encode(Module::t('main', 'for')) ?> <?= Typewriter::widget() ?>
			</h2>
		</div>
		<div class="mb-3 text-lg text-center">
			<?= Html::encode(Module::t('main', 'We enable you to run any&nbsp;ads on any ad&nbsp;platform.  No&nbsp;bans, no&nbsp;hassle.'), false) ?>
		</div>
		<div class="d-table m-auto">
			<div class="d-flex flex-column flex-sm-row justify-content-around mb-3">
				<?= Html::a(Module::t('site', 'Sign Up Now'), '@clients/signup', [
					'class' => 'btn btn-lg text-center btn-primary px-4 m-3',
					'style' => 'min-width: 200px;',
					'target' => '_blank',
				]) ?>
				<?= Html::a(Module::t('site', 'Clients Sign-In'), '@clients/login', [
					'class' => 'btn btn-lg text-center btn-outline-secondary bg-white px-4 m-3',
					'style' => 'min-width: 200px;',
					'target' => '_blank',
				]) ?>
			</div>
		</div>
	</div>
</div>
