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
use app\widgets\ui\Docs;
use app\widgets\ui\FlagIcon;
use yii\helpers\Html;

?>
<footer class="main-footer bg-dark border-0 py-5">
	<div class="container p-5">
		<div class="row">
			<div class="col-md-5 text-light">
				<img src="/img/adspect-white.svg" class="mb-3" style="max-width: 200px;">
				<div class="mb-3">
					<span class="text-nowrap">
						&copy; 2019&ndash;<?= date('Y') ?> XBilling.
					</span>
					<span class="text-nowrap">
						<?= Module::t('site', 'All rights reserved.') ?>
					</span>
				</div>
				<div class="mb-3 text-lg">
					<?= Html::a(FlagIcon::widget(['countryCode' => 'us']), '/en/' . $section) ?>
					<?= Html::a(FlagIcon::widget(['countryCode' => 'ru']), '/ru/' . $section, [
						'class' => 'ml-2',
					]) ?>
				</div>
				<div class="text-xs mb-3 mb-md-0">
					<?= Module::t('site', 'Operated by') ?> Global&nbsp;Affiliate&nbsp;Network Limited.
					<?= Module::t('site', 'Registered at') ?> Trust&nbsp;Company&nbsp;Complex, Ajeltake Road,
					Ajeltake Island, Majuro, Republic&nbsp;of the&nbsp;Marshall&nbsp;Islands, MH96960.
				</div>
			</div>
			<div class="col-md">
				<div class="text-lg font-weight-bold">
					<?= Module::t('site', 'Product') ?>
				</div>
				<?= Html::ul([
					Html::a(Module::t('site', 'Overview'), '.#product'),
					Html::a(Module::t('site', 'Pricing'), '.#pricing'),
					Html::a(Module::t('site', 'Sign Up'), '@clients/signup', [
						'target' => '_blank',
					]),
					Html::a(Module::t('site', 'Clients Area'), '@clients/login', [
						'target' => '_blank',
					]),
				], [
					'encode' => false,
					'class' => 'list-unstyled my-3',
				]) ?>
			</div>
			<div class="col-md">
				<div class="text-lg font-weight-bold">
					<?= Module::t('site', 'Resources') ?>
				</div>
				<?= Html::ul([
					Html::a(Module::t('site', 'FAQ'), 'faq'),
					Docs::widget([
						'content' => Module::t('site', 'Documentation'),
					]),
					Html::a(Module::t('site', 'Terms of Use'), 'terms'),
					Html::a('Comsign', 'https://comsign.io/', [
						'rel' => 'noopener',
						'target' => '_blank',
					]),
				], [
					'encode' => false,
					'class' => 'list-unstyled my-3',
				]) ?>
			</div>
			<div class="col-md">
				<div class="text-lg font-weight-bold">
					<?= Module::t('site', 'Contacts') ?>
				</div>
				<?= Html::ul([
					Html::a(Html::encode(Module::t('site', 'Marketing & PR')), '@marketing', [
						'rel' => 'noopener noreferrer',
						'target' => '_blank',
					]),
					Html::a(Module::t('site', '{0} Support', 'XBilling'), '@support', [
						'rel' => 'noopener noreferrer',
						'target' => '_blank',
					]),
					Html::a(Module::t('site', '{0} Support', 'Comsign'), '@comsign-support', [
						'rel' => 'noopener noreferrer',
						'target' => '_blank',
					]),
				], [
					'encode' => false,
					'class' => 'list-unstyled my-3',
				]) ?>
			</div>
		</div>
	</div>
</footer>
