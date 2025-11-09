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
<div class="bg-primary bg-blue-gradient">
	<div class="container py-5">
		<div class="row">
			<div class="col my-5 text-center">
				<h1>
					<?= Module::t('site', 'Getting Started Is Easy') ?>
				</h1>
				<div class="text-lg mb-4">
					<?= Module::t('site', 'Sign up for an account and explore the platform for free.') ?>
				</div>
				<?= Html::a(Module::t('site', 'Sign Up Now'), '@clients/signup', [
					'class' => 'btn btn-lg bg-white text-center px-4',
					'style' => 'min-width: 200px;',
					'target' => '_blank',
				]) ?>
			</div>
		</div>
	</div>
</div>
