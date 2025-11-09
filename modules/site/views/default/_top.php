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
use app\modules\site\widgets\logocarousel\LogoCarousel;
use yii\bootstrap4\Carousel;
use yii\helpers\Html;

?>
<?= Carousel::widget([
	'crossfade' => true,
	'options' => [
		'class' => 'd-none d-md-block text-white',
	],
	'clientOptions' => [
		'ride' => 'carousel',
		'pause' => false,
		'interval' => 6000,
	],
	'items' => [
		['content' => $this->render('_banner-adspect')],
		['content' => $this->render('_banner-cloaking')],
		['content' => $this->render('_banner-bots')],
//		['content' => $this->render('_banner-generator')],
		['content' => $this->render('_banner-vla')],
		['content' => $this->render('_banner-tracker')],
	],
]) ?>

<div class="container text-center pt-5 pt-md-0 pb-5">
	<div class="row">
		<div class="col py-5">
			<h2>
				<?= Html::encode(Module::t('site', 'Advertise anything anywhere.  Without&nbsp;bans.'), false) ?>
			</h2>
			<div class="mb-3 text-lg">
				<?= Html::encode(Module::t('site', 'Advertising network bans your accounts? We&nbsp;have&nbsp;a&nbsp;solution!'), false) ?><br>
				<?= Html::encode(Module::t('site', 'XBilling reliably cloaks each and every advertising platform.'), false) ?>
			</div>
			<div class="d-table m-auto">
				<div class="d-flex flex-column flex-sm-row justify-content-around mb-3">
					<?= Html::a(Module::t('site', 'Sign Up Now'), '@clients/signup', [
						'class' => 'btn btn-lg text-center btn-primary px-4 mx-3 mt-3',
						'style' => 'min-width: 200px;',
						'target' => '_blank',
					]) ?>
					<?= Html::a(Module::t('site', 'Clients Sign-In'), '@clients/login', [
						'class' => 'btn btn-lg text-center btn-outline-secondary bg-white px-4 mx-3 mt-3',
						'style' => 'min-width: 200px;',
						'target' => '_blank',
					]) ?>
				</div>
			</div>
			<div class="d-flex align-items-center mt-0 mt-md-4">
				<?= LogoCarousel::widget([
					'clientOptions' => [
						'ride' => 'carousel',
						'pause' => false,
						'interval' => 6000,
					],
					'logos' => [
						'/img/src/mono/yndx.svg' => 88,
						'/img/src/mono/bing.svg' => 75,
						'/img/src/mono/face.svg' => 105,
						'/img/src/mono/gads.svg' => 88,
						'/img/src/mono/twtt.svg' => 35,
						'/img/src/mono/ttok.svg' => 100,

						'/img/src/mono/inst.svg' => 110,
						'/img/src/mono/vkon.svg' => 135,
						'/img/src/mono/yhoo.svg' => 95,
						'/img/src/mono/quor.svg' => 80,
						'/img/src/mono/tube.svg' => 100,
						'/img/src/mono/link.svg' => 100,

						'/img/src/mono/mytg.svg' => 130,
						'/img/src/mono/tabo.svg' => 90,
						'/img/src/mono/apps.svg' => 100,
						'/img/src/mono/play.svg' => 130,
						'/img/src/mono/outb.svg' => 100,
						'/img/src/mono/snap.svg' => 105,

						'/img/src/mono/revc.svg' => 130,
						'/img/src/mono/mgid.svg' => 75,
						'/img/src/mono/exoc.svg' => 90,
						'/img/src/mono/star.svg' => 90,
						'/img/src/mono/terr.svg' => 120,
						'/img/src/mono/zero.svg' => 115,
					],
				]) ?>
			</div>
		</div>
	</div>
</div>
