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
use yii\helpers\Html;

$css = <<<'css'
	.tile {
		background: #295ada;
		border-radius: 24px;
		height: 100%;
		padding: 2rem;
	}
	.tile img {
		max-height: 100px;
	}
css;
$this->registerCss($css);

?>
<div class="py-5">
	<div class="container text-center">
		<div class="row">
			<div class="col mt-5 mb-4">
				<h2>
					<?= Html::encode(Module::t('site', 'Flexible Integration')) ?>
				</h2>
				<div class="text-lg">
					<?= Html::encode(Module::t('site', 'XBilling can be integrated with any website or tracker.'), false) ?>
				</div>
			</div>
		</div>

		<div class="row mt-4 mb-5">
			<div class="col-12 col-md-6 col-lg-3 px-3 pt-3 pb-md-3">
				<div class="tile">
					<img src="/img/main/anonymous.png">
					<div class="my-4 text-lg font-weight-bold">
						<?= Html::encode(Module::t('site', 'Bulletproof Cloaking')) ?>
					</div>
					<div class="d-table m-auto text-left">
						<?= Html::encode(Module::t('site', 'XBilling reliably cloaks a long list of advertising platforms: Google, Facebook, TikTok, Bing, X&nbsp;(Twitter), Yandex, Snapchat, Taboola, Outbrain, Google&nbsp;Play, App&nbsp;Store, and many more.'), false) ?>
						<?= Html::ul([
							Docs::widget([
								'uri' => 'how-it-works.html',
								'content' => Module::t('site', 'More Information') . '&nbsp;<i class="fas fa-angle-right"></i>',
								'options' => [
									'class' => 'mt-3',
								],
							]),
						], [
							'encode' => false,
							'class' => 'list-unstyled mt-3 mb-0 text-md',
						]) ?>
					</div>
				</div>
			</div>
			<div class="col-12 col-md-6 col-lg-3 px-3 pt-3 pb-md-3">
				<div class="tile">
					<img src="/img/main/crawler.png">
					<div class="my-4 text-lg font-weight-bold">
						<?= Html::encode(Module::t('site', 'Checker Bots Protection')) ?>
					</div>
					<div class="d-table m-auto text-left">
						<?= Html::encode(Module::t('site', 'XBilling blocks all kinds of website checkers: Google&nbsp;Safe&nbsp;Browsing, VirusTotal, Kaspersky, BrandVerity, GeoEdge, AdSecure, The&nbsp;Media&nbsp;Trust, Confiant, Ad&nbsp;Lightning, etc.'), false) ?>
						<?= Html::ul([
							Docs::widget([
								'uri' => 'how-it-works.html',
								'content' => Module::t('site', 'More Information') . '&nbsp;<i class="fas fa-angle-right"></i>',
								'options' => [
									'class' => 'mt-3',
								],
							]),
						], [
							'encode' => false,
							'class' => 'list-unstyled mt-3 mb-0 text-md',
						]) ?>
					</div>
				</div>
			</div>
			<div class="col-12 col-md-6 col-lg-3 px-3 pt-3 pb-md-3">
				<div class="tile">
					<img src="/img/main/checker.png">
					<div class="my-4 text-lg font-weight-bold">
						<?= Html::encode(Module::t('site', 'Spy Services Protection')) ?>
					</div>
					<div class="d-table m-auto text-left">
						<?= Html::encode(Module::t('site', 'XBilling protects your ad campaigns from spy services with 100% efficiency, including AdPlexity, AdClarity, AdSpy, Adheart, Anstrex, AdSpyder, and many others.'), false) ?>
						<?= Html::ul([
							Docs::widget([
								'uri' => 'how-it-works.html',
								'content' => Module::t('site', 'More Information') . '&nbsp;<i class="fas fa-angle-right"></i>',
								'options' => [
									'class' => 'mt-3',
								],
							]),
						], [
							'encode' => false,
							'class' => 'list-unstyled mt-3 mb-0 text-md',
						]) ?>
					</div>
				</div>
			</div>
			<div class="col-12 col-md-6 col-lg-3 px-3 pt-3 pb-md-3">
				<div class="tile">
					<img src="/img/main/click.png">
					<div class="my-4 text-lg font-weight-bold">
						<?= Html::encode(Module::t('site', 'Click Fraud Protection')) ?>
					</div>
					<div class="d-table m-auto text-left">
						<?= Html::encode(Module::t('site', 'XBilling detects click fraud in any form, even the&nbsp;most advanced click farms built on headless browsers like Headless&nbsp;Chrome, Puppeteer, Playwright, Selenium, PhantomJS, ZennoPoster, etc.'), false) ?>
						<?= Html::ul([
							Docs::widget([
								'uri' => 'use-cases.html#blacklist-bot-zones',
								'content' => Module::t('site', 'More Information') . '&nbsp;<i class="fas fa-angle-right"></i>',
								'options' => [
									'class' => 'mt-3',
								],
							]),
						], [
							'encode' => false,
							'class' => 'list-unstyled mt-3 mb-0 text-md',
						]) ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
