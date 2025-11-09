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

$this->title = Module::t('faq', 'Frequently Asked Questions');

?>
<div class="container">
	<div class="row pt-5">
		<div class="col my-5 text-center">
			<h1>
				<?= Html::encode($this->title) ?>
			</h1>
			<div class="text-md text-muted">
				<?= Html::encode(Module::t('faq', 'Last updated')) ?>:
				<?= Html::encode(Yii::$app->formatter->asDate(filemtime(__FILE__))) ?>
			</div>
		</div>
	</div>

	<div class="row justify-content-center py-5">
		<div class="col-lg-9">
			<?= Accordion::widget([
				'options' => [
					'style' => [
						'font-size' => '1rem',
					],
				],
				'itemToggleOptions' => [
					'class' => 'btn-block pl-0 text-body',
					'style' => 'font-size: 1.25rem !important',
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
						'label' => Module::t('faq', 'Do you cloak Google?'),
						'content' => Module::t('faq', 'Yes, XBilling cloaks all of the Google products, including Google&nbsp;Search, Google&nbsp;Display Network&nbsp;(GDN), Universal App Campaigns&nbsp;(UAC), YouTube, and Google&nbsp;Safe&nbsp;Browsing.'),
					],
					[
						'label' => Module::t('faq', 'Do you cloak Google tracking template?'),
						'content' => Module::t('faq', 'Yes, XBilling is fully compatible with Google tracking&nbsp;template and cloaks it just as good as regular Google&nbsp;Ads campaigns.'),
					],
					[
						'label' => Module::t('faq', 'Do you cloak Facebook?'),
						'content' => Module::t('faq', 'Yes, XBilling cloaks all Meta&nbsp;Ads placements, i.e. both Facebook and Instagram.'),
					],
					[
						'label' => Module::t('faq', 'Do you cloak TikTok?'),
						'content' => Module::t('faq', 'Yes, XBilling cloaks both TikTok&nbsp;Ads and regular links posted on the social network.'),
					],
					[
						'label' => Module::t('faq', 'Do you cloak BrandVerity?'),
						'content' => Module::t('faq', 'Yes, XBilling cloaks BrandVerity, AdPolice, and similar brand compliance services.'),
					],
					[
						'label' => Module::t('faq', 'Do you cloak GeoEdge and other ad checkers?'),
						'content' => Module::t('faq', 'Yes, XBilling cloaks GeoEdge and similar ad scoring services, including The&nbsp;Media&nbsp;Trust, Confiant, AdSecure, Integral&nbsp;Ad&nbsp;Science, Ad&nbsp;Lightning, and others.'),
					],
					[
						'label' => Module::t('faq', 'Do you cloak MetaMask?'),
						'content' => Module::t('faq', 'Yes, XBilling cloaks MetaMask site checking bots.'),
					],
					[
						'label' => Module::t('faq', 'Do you cloak Stripe?'),
						'content' => Module::t('faq', 'Yes, XBilling cloaks Stripe, PayPal, Skrill, and other payment processing services.'),
					],
					[
						'label' => Module::t('faq', 'Do you cloak spy services?'),
						'content' => Module::t('faq', 'Yes, XBilling cloaks spy services such as AdPlexity, AdClarity, AdSpy, Adheart, Anstrex, AdSpyder, and others.'),
					],
					[
						'label' => Module::t('faq', 'Do you accept crypto payments?'),
						'content' => Html::tag('p', Module::t('faq', 'Yes, we accept and encourage crypto payments:')) .
							Html::ul([
								'USDT (TRC-20, ERC-20)',
								'USDC (ERC-20)',
								'Ether (ETH)',
							]) .
							Module::t('faq', 'Additional payment options may be available upon request.'),
					],
					[
						'label' => Module::t('faq', 'Do I need programming knowledge to use XBilling?'),
						'content' => Module::t('faq', 'No, you do not need any programming experience to use XBilling.  All settings are in the web interface, you do not have to edit PHP files to change them.'),
					],
					[
						'label' => Module::t('faq', 'Is there a limit on the number of ad campaigns?'),
						'content' => Module::t('faq', 'No, there is no limit on the number of advertising campaigns.  You can run any number of campaigns.'),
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
						'label' => Module::t('faq', 'Do you support integration with trackers?'),
						'content' => Module::t('faq', 'Yes, XBilling can be integrated with any tracker.  We provide several integration options that cover all existing trackers and all possible setups.'),
					],
					[
						'label' => Module::t('faq', 'Do you check clicks with other services?'),
						'content' => Html::tag('p', Module::t('faq', 'Yes, XBilling checks clicks with numerous third party data providers in addition to its own databases and heuristic filters, including:')) .
							Html::ul([
								Module::t('faq', '<strong>{0} competing cloaking services:</strong> if you are currently using a different cloaker, then most likely XBilling already has it integrated inside', 12),
								'MaxMind minFraud Web Services',
								'MaxMind GeoIP2 Anonymous IP Database',
								'IP2Location DB23',
								'IPQualityScore IP Reputation Check',
								'Scamalytics IP Address Fraud Check',
								Module::t('faq', 'and others.'),
							], [
								'encode' => false,
							]) .
							Module::t('faq', 'XBilling combines all of these services to provide truly unmatched protection.'),
					],
					[
						'label' => Module::t('faq', 'Do you support zero redirect cloaking?'),
						'content' => Module::t('faq', 'Yes, XBilling provides several zero redirect cloaking methods, including local file loading, HTML insertion (also known as &ldquo;curl&rdquo;), website mirroring (reverse proxy), and iframe.'),
					],
					[
						'label' => Module::t('faq', 'Do you support website mirroring?'),
						'content' => Module::t('faq', 'Yes, XBilling can mirror third party websites on the fly, creating complete navigatable replicas.  The feature is called &ldquo;reverse proxy.&rdquo;'),
					],
					[
						'label' => Module::t('faq', 'Do you support cloaking with iframe?'),
						'content' => Module::t('faq', 'Yes, XBilling can display other websites in iframe without changing the browser&rsquo;s address bar.'),
					],
					[
						'label' => Module::t('faq', 'Do you support WordPress websites?'),
						'content' => Module::t('faq', 'Yes, XBilling fully supports WordPress websites as safe pages, money pages, or both.'),
					],
					[
						'label' => Module::t('faq', 'Do you support JavaScript integration?'),
						'content' => Module::t('faq', 'Yes, XBilling supports JavaScript integration that can be used with Shopify, Tilda, GitHub, and other third party websites.'),
					],
					[
						'label' => Module::t('faq', 'Do you support Cloudflare and similar CDNs?'),
						'content' => Module::t('faq', 'Yes, XBilling fully supports Cloudflare in proxy mode.  It is also compatible with other CDN vendors like Fastly, KeyCDN, Amazon CloudFront, etc.'),
					],
					[
						'label' => Module::t('faq', 'Do you detect proxies and VPN services?'),
						'content' => Html::tag('p', Module::t('faq', 'Yes, XBilling employs multi-level device fingerprinting to detect all sorts of anonymizing technology, including:')) .
							Html::ul([
								Module::t('faq', 'Public proxies, both SOCKS and HTTP'),
								Module::t('faq', 'Residential and mobile proxies, including Bright Data (ex-Luminati) and GeoSurf'),
								Module::t('faq', 'Tor exit nodes'),
								Module::t('faq', 'Public VPN services'),
								Module::t('faq', 'Private VPN services such as self-hosted OpenVPN servers'),
								Module::t('faq', 'and others.'),
							]),
					],
					[
						'label' => Module::t('faq', 'Do you detect click fraud?'),
						'content' => Html::tag('p', Module::t('faq', 'Yes, XBilling detects click fraud in all traffic types: context ads, native ads, push notifications, popunder, etc.  <strong>XBilling is the only service that detects the most advanced bot frameworks,</strong> including:')) .
							Html::ul([
								Module::t('faq', 'Puppeteer, including Puppeteer Extra'),
								Module::t('faq', 'Playwright, including Playwright Extra'),
								Module::t('faq', 'Selenium'),
								Module::t('faq', 'PhantomJS'),
								Module::t('faq', 'ZennoPoster'),
								Module::t('faq', 'and others.'),
							]),
					],
					[
						'label' => Module::t('faq', 'Do you support IPv6?'),
						'content' => Module::t('faq', 'Yes, XBilling fully supports IPv6 traffic and filters it just as good as IPv4 traffic.'),
					],
					[
						'label' => Module::t('faq', 'Do you support A/B testing?'),
						'content' => Module::t('faq', 'Yes, XBilling provides automatic A/B testing of money pages.'),
					],
					[
						'label' => Module::t('faq', 'Do you support money page rotation?'),
						'content' => Module::t('faq', 'Yes, XBilling provides automatic money page rotation on timer.'),
					],
					[
						'label' => Module::t('faq', 'Do you have an API?'),
						'content' => Module::t('faq', 'Yes, XBilling provides a full-featured REST API that lets you completely automate your work.'),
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
				],
			]) ?>
		</div>
	</div>

	<div class="text-center text-lg my-5">
		<?= Module::t('site', Html::encode('Haven&rsquo;t found the answer to your question?', false)) ?>
		<div class="d-table m-auto pb-4">
			<div class="d-flex flex-column flex-sm-row justify-content-around mb-3">
				<?= Docs::widget([
					'content' => Module::t('site', 'Read Documentation') . '&ensp;<i class="fas fa-angle-right"></i>',
					'options' => [
						'class' => 'btn btn-lg text-center btn-primary px-4 mx-3 mt-3',
					],
				]) ?>
				<?= Html::a(Module::t('site', 'Talk to our Team') . '&ensp;<i class="fas fa-angle-right"></i>', '@support', [
					'class' => 'btn btn-lg text-center btn-outline-secondary px-4 mx-3 mt-3',
					'rel' => 'noopener noreferrer',
					'target' => '_blank',
				]) ?>
			</div>
		</div>
	</div>
</div>
