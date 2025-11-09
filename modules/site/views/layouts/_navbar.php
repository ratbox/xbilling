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
use app\widgets\menu\MenuButton;
use app\widgets\ui\Docs;
use app\widgets\ui\FlagIcon;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\JsExpression;

$collapseMenu = new JsExpression('$(".navbar-toggler:not(.collapsed)").click()');

?>
<div class="main-header">
	<nav class="navbar navbar-expand-md navbar-light px-0" role="navigation">
		<div class="container wide">
			<?= Html::a(Html::img('/img/adspect.svg', [
				'alt' => 'XBilling',
				'class' => 'd-block',
				'style' => 'width: 116px;',
			]), Url::home(), [
				'class' => 'navbar-brand ml-2 ml-md-0',
			]) ?>
			<?= MenuButton::widget([
				'target' => '#navbarCollapse',
			]) ?>
			<div id="navbarCollapse" class="collapse navbar-collapse order-3 justify-content-center">
				<ul class="navbar-nav">
					<li class="nav-item">
						<?= Html::a(Module::t('site', 'Main'), '.#', [
							'class' => 'nav-link',
							'onclick' => $collapseMenu,
						]) ?>
					</li>
					<li class="nav-item">
						<?= Html::a(Module::t('site', 'Product'), '.#product', [
							'class' => 'nav-link',
							'onclick' => $collapseMenu,
						]) ?>
					</li>
					<li class="nav-item">
						<?= Html::a(Module::t('site', 'Pricing'), '.#pricing', [
							'class' => 'nav-link',
							'onclick' => $collapseMenu,
						]) ?>
					</li>
					<li class="nav-item">
						<?= Html::a(Module::t('site', 'FAQ'), 'faq', [
							'class' => 'nav-link',
						]) ?>
					</li>
					<li class="nav-item">
						<?= Docs::widget([
							'content' => Module::t('site', 'Documentation'),
							'options' => [
								'class' => 'nav-link',
							],
						]) ?>
					</li>
					<li class="nav-item d-none d-md-block ml-3">
					<?php if (Yii::$app->language !== 'en-US'): ?>
						<?= Html::a(FlagIcon::widget(['countryCode' => 'us']), "/en/$section", [
							'class' => 'nav-link',
						]) ?>
					<?php else: ?>
						<?= Html::a(FlagIcon::widget(['countryCode' => 'ru']), "/ru/$section", [
							'class' => 'nav-link',
						]) ?>
					<?php endif ?>
					</li>
					<li class="nav-item d-md-none">
					<?php if (Yii::$app->language === 'ru-RU'): ?>
						<?= Html::a(FlagIcon::widget(['countryCode' => 'us']) . '&ensp;English', "/en/$section", [
							'class' => 'nav-link',
						]) ?>
					<?php else: ?>
						<?= Html::a(FlagIcon::widget(['countryCode' => 'ru']) . '&ensp;Русский', "/ru/$section", [
							'class' => 'nav-link',
						]) ?>
					<?php endif ?>
					</li>
					<li class="nav-item d-md-none">
						<div class="nav-link mb-5">
							<div class="d-flex justify-content-around py-3">
								<?= Html::a(Module::t('site', 'Clients Area'), '@clients/login', [
									'class' => 'btn btn-primary text-center px-3 mx-2',
									'target' => '_blank',
								]) ?>
								<?= Html::a(Module::t('site', 'Sign Up Now'), '@clients/signup', [
									'class' => 'btn btn-outline-secondary text-center px-3 mx-2',
									'target' => '_blank',
								]) ?>
							</div>
						<div>
					</li>
				</ul>
			</div>
			<ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto d-none d-md-flex">
				<li class="nav-item">
					<?= Html::a(Module::t('site', 'Clients Area'), '@clients/login', [
						'class' => 'btn btn-sm btn-primary px-3',
						'style' => 'min-width: 105px',
						'target' => '_blank',
					]) ?>
				</li>
			</ul>
		</div>
	</nav>
</div>
