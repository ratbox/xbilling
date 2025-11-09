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

?>
<div class="bg-dark" style="background: url(/img/bg/x.svg) center; background-size: cover;">
	<div class="container py-5">
		<div class="row justify-content-start py-5">
			<div class="col-lg-7">
				<h2 class="mb-3">
					<?= Html::encode(Module::t('site', 'Cloaker Aggregator')) ?>
				</h2>
				<div class="mb-3 text-md">
					<?= Html::encode(Module::t('site', 'Currently using a different cloaker?  Good news: most likely it is already integrated inside XBilling.')) ?>
				</div>
				<div class="text-md">
					<?= Html::encode(Module::t('site', 'XBilling aggregates other cloakers: we attached twelve of our main competitors under the hood, i.e. XBilling filters traffic as good as all of them combined at the very least.')) ?>
				</div>
			</div>
		</div>

		<div class="row justify-content-end py-5">
			<div class="col-lg-7">
				<h2 class="mb-3">
					<?= Html::encode(Module::t('site', 'Integrate With Any&nbsp;Tracker'), false) ?>
				</h2>
				<div class="mb-3 text-md">
					<?= Html::encode(Module::t('site', 'XBilling offers several integration types, using both PHP and JavaScript, that let you integrate it with any affiliate tracker.')) ?>
				</div>
				<div class="text-md">
					<?= Html::encode(Module::t('site', 'XBilling supports integration with third party websites: Shopify, Tilda, GitHub, you name it.  Integration with WordPress websites is also supported.')) ?>
				</div>
				<?= Docs::widget([
					'uri' => 'integration.html',
					'content' => Module::t('site', 'More Information') . '&ensp;<i class="fas fa-angle-right"></i>',
					'options' => [
						'class' => 'btn btn-lg text-center btn-outline-light px-4 my-3',
					],
				]) ?>
			</div>
<?php /*
			<div class="col-lg-5">
				<h2 class="mb-3">
					<?= Html::encode(Module::t('site', 'More Features')) ?>
				</h2>
				<?= Html::ul([
					Module::t('site', 'Ability to run any ads on any ad platform without bans'),
					Module::t('site', 'Long-living, uninterrupted advertising campaigns'),
					Module::t('site', 'Less money wasted on non-converting sources'),
					Module::t('site', 'Built-in safe page generator with AI-generated content'),
					Module::t('site', 'Built-in tracker with flexible funnel builder'),
					Module::t('site', '1.6+ billion IPv4 addresses in main blocklist'),
					Module::t('site', '2.3+ billion IPv4 addresses in paranoid blocklist'),
					Module::t('site', 'Full IPv6 support: 19000+ networks in IPv6 blocklist'),
					Module::t('site', 'Full CDN support, including Cloudflare in proxy mode'),
					Module::t('site', 'Cloaking of ad network bots and moderators'),
					Module::t('site', 'Cloaking of manual campaign reviews'),
					Module::t('site', 'Cloaking of antivirus bots, including Google Safe Browsing'),
					Module::t('site', 'Detection of click fraud (fake clicks)'),
					Module::t('site', 'Multilayer fingerprinting: JavaScript, TCP/IP, and SSL/TLS'),
					Module::t('site', 'Detects both public and private (self-hosted) VPN services'),
					Module::t('site', 'Detects proxies: datacenter, residential, and mobile'),
					Module::t('site', 'Detects Tor exit nodes, I2P outproxies, and anonymizers'),
					Module::t('site', 'Manual filters by country, OS, browser, and time zone'),
					Module::t('site', 'Manual filters by user agent and referrer regular expressions'),
					Module::t('site', 'Manual IP/ASN blacklists and whitelists'),
					Module::t('site', 'Automatic IP blacklist population in review mode'),
					Module::t('site', 'Automatic A/B testing of offers and landing pages'),
					Module::t('site', 'Automatic timer-based rotation of money pages'),
					Module::t('site', 'Flexible rules for URL parameter filtering and manipulation'),
					Module::t('site', 'Full-featured ad tracker with all major marketing metrics'),
					Module::t('site', 'Detailed per-click reporting'),
					Module::t('site', 'Detailed aggregate reporting with flexible funnel builder'),
					Module::t('site', 'REST API for traffic streams management'),
					Module::t('site', 'No KYC, no traffic policies, no questions asked'),
				], [
					'class' => 'list-unstyled',
				]) ?>
			</div>
*/ ?>
		</div>
	</div>
</div>
