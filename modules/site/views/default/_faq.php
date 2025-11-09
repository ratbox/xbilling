<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

use app\models\Account;
use app\modules\site\Module;
use app\widgets\ui\Accordion;
use app\widgets\ui\Docs;
use yii\helpers\Html;

$css = <<<'css'
	.faq {
		background: #2d2d32;
		border-radius: 24px;
	}
	.faq .card {
		border-color: #444 !important;
		border-top-style: dotted !important;
		color: #d5d5d8;
		background: transparent !important;
	}
	.faq .card:first-of-type {
		border-top: none !important;
	}
	.faq .card:last-of-type {
		border-bottom: none !important;
	}
	.faq a {
		color: #fff;
		font-weight: 500;
	}
css;
$this->registerCss($css);

?>
<div class="bg-dark">
	<div class="container py-5">
		<div class="row">
			<div class="col mt-5 mb-4 text-center">
				<h2 class="text-white">
					<?= Html::encode(Module::t('site', 'Quick Questions')) ?>
				</h2>
				<div class="text-lg" style="color: #d5d5d8;">
					<?= Module::t('site', 'Complete list of questions and answers may be found {0}.',
						Html::a(Module::t('site', 'on its own page'), 'faq', [
							'class' => 'font-weight-bold text-white',
							'style' => 'text-decoration: underline;',
						])) ?>
				</div>
			</div>
		</div>
		<div class="row justify-content-center py-5">
			<div class="col-lg-9">
				<?= Accordion::widget([
					'options' => [
						'class' => 'faq p-sm-5',
						'style' => 'font-size: 1rem !important;',
					],
					'itemToggleOptions' => [
						'class' => 'btn-block pl-0 text-white',
						'style' => 'font-size: 1.25rem !important;',
					],
					'items' => [
						[
							'label' => Module::t('faq', 'What is cloaking?'),
							'content' => Module::t('faq', 'Cloaking is a security mechanism that prevents unauthorized access to your website: legitimate visitors are allowed to view real website content whereas bots, competitors, and other malicious actors see a different version of it.'),
						],
						[
							'label' => Module::t('faq', 'What am I allowed to advertise with XBilling?'),
							'content' => Module::t('faq', 'You may advertise anything you want.  XBilling follows a no questions asked policy: we do not care what you run and do not enforce any content rules.'),
						],
						[
							'label' => Module::t('faq', 'What makes you better than competitors?'),
							'content' => Html::tag('p', Module::t('faq', 'XBilling offers major advantages over competitors:')) .
								Html::ol([
									Module::t('faq', 'XBilling aggregates other cloakers: <strong>we check clicks with {0} competing cloaking services</strong> in addition to our own databases and filters, which makes us at least as good as all of them combined.  If you are currently using a different cloaker, then most likely XBilling already has it integrated inside.', 12),
									Module::t('faq', 'XBilling has the largest IP address databases in industry: 1.6+ billion IPv4 addresses in the main database, 2.3+ billion IPv4 addresses in the paranoid database, and 33000+ IPv6 networks.'),
									Module::t('faq', 'XBilling is the first cloaking service to filter by JavaScript fingerprints.'),
									Module::t('faq', 'XBilling is the only service that filters by TCP/IP fingerprints.'),
									Module::t('faq', 'XBilling is the only service that filters by SSL/TLS fingerprints.'),
									Module::t('faq', 'XBilling is the only service that uses true VLA™ machine learning based on a discrete Bayes classifier.  It is a&nbsp;real thing, not just a marketing trick.'),
									Module::t('faq', 'XBilling has a built-in safe page generator that creates complete WordPress websites.'),
									Module::t('faq', 'XBilling has a built-in tracker with detailed reporting, subaccounting, automatic A/B testing, automatic money page rotation, and other features.'),
									Module::t('faq', 'XBilling provides an API for automating your work.'),
								], [
									'encode' => false,
									'itemOptions' => [
										'class' => 'mb-1',
									],
								]) .
								Module::t('faq', 'And that&rsquo;s just a few of our key advantages.'),
						],
						[
							'label' => Module::t('faq', 'Do you cloak Google tracking template?'),
							'content' => Module::t('faq', 'Yes, XBilling is fully compatible with Google tracking&nbsp;template and cloaks it just as good as regular Google&nbsp;Ads campaigns.'),
						],
						[
							'label' => Module::t('faq', 'Do I need programming knowledge to use XBilling?'),
							'content' => Module::t('faq', 'No, you do not need any programming experience to use XBilling.  All settings are in the web interface, you do not have to edit PHP files to change them.'),
						],
						[
							'label' => Module::t('faq', 'Is there a limit on the number of ad campaigns?'),
							'content' => Module::t('faq', 'No, there is no limit on the number of advertising campaigns.  You can run any number of campaigns.',),
						],
						[
							'label' => Module::t('faq', 'Is there a limit on the number of domains or websites?'),
							'content' => Module::t('faq', 'No, there is no limit on the number of domains or websites.  You can cloak any number of websites with XBilling.'),
						],
						[
							'label' => Module::t('faq', 'Is there a limit on the number of clicks?'),
							'content' => Module::t('faq', 'No, there is no limit on the number of clicks.  You can run any traffic volumes.'),
						],
						[
							'label' => Module::t('faq', 'Do you provide safe pages?'),
							'content' => Module::t('faq', 'Yes, XBilling provides a built-in safe page generator by {0}.', Html::a('Comsign', '@comsign', [
								'rel' => 'noopener',
								'target' => '_blank',
							])),
						],
						[
							'label' => Module::t('faq', 'Do you have a referral program?'),
							'content' => Module::t('faq', 'Yes, XBilling has a {fee} referral program.  You can find more information in the {chapter} chapter of XBilling documentation.', [
								'fee' => Yii::$app->formatter->asPercent(Account::REFERRAL_FEE),
								'chapter' => Docs::widget([
									'uri' => 'ref-program.html',
									'content' => Module::t('faq', 'Referral Program'),
								]),
							]),
						],
						[
							'label' => Module::t('faq', 'Do you have an API?'),
							'content' => Module::t('faq', 'Yes, XBilling provides a full-featured REST API that lets you completely automate your work.'),
						],
					],
				]) ?>
			</div>
		</div>
		<div class="text-center text-lg mt-4">
			<?= Module::t('site', Html::encode('Haven&rsquo;t found the answer to your question?', false)) ?>
			<div class="d-table m-auto pb-4">
				<div class="d-flex flex-column flex-sm-row justify-content-around mb-3">
					<?= Html::a(Module::t('site', 'Read Complete FAQ') . '&ensp;<i class="fas fa-angle-right"></i>', 'faq', [
						'class' => 'btn btn-lg text-center btn-light px-4 mx-3 mt-3',
					]) ?>
					<?= Docs::widget([
						'content' => Module::t('site', 'Read Documentation') . '&ensp;<i class="fas fa-angle-right"></i>',
						'options' => [
							'class' => 'btn btn-lg text-center btn-outline-light px-4 mx-3 mt-3',
						],
					]) ?>
				</div>
			</div>
		</div>
	</div>
</div>
