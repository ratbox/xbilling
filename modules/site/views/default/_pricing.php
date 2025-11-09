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

$css = <<<'css'
	.crypto img {
		width: 56px;
		border: 3px solid #fff;
		border-radius: 50%;
	}
	.crypto img + img {
		margin-left: -16px;
	}
css;
$this->registerCss($css);

?>
<a id="pricing"></a>
<div class="bg-light-tint">
	<div class="container py-5">
		<div class="row">
			<div class="col text-center pt-5">
				<h2>
					<?= Html::encode(Module::t('site', 'Pricing and Payments')) ?>
				</h2>
				<div class="text-lg mb-4">
					<?= Html::encode(Module::t('site', 'We protect your privacy by accepting crypto payments.')) ?>
				</div>
				<div class="crypto">
					<img src="/img/crypto/ton-circle.svg">
					<img src="/img/crypto/ethereum-circle.svg">
					<img src="/img/crypto/bitcoin-circle.svg">
					<img src="/img/crypto/tether-circle.svg">
					<img src="/img/crypto/usdc-circle.svg">
				</div>
	<?php /*
				<div class="mt-4 text-muted">
					<?= Html::encode(Module::t('main', 'XBilling does not collect any personal information associated with clients, their payment methods, or transactions.  All client interaction with XBilling is completely anonymous and is not subject to Know Your Customer (KYC) procedures.  Likewise payment transactions are not subject to AML checks.  XBilling encourages and protects client privacy by using non-custodial cryptocurrency payments.  Additional payment options may be available upon request.')) ?>
				</div>
	*/ ?>
			</div>
		</div>

		<?= $this->render('//invoice/_plans-adspect') ?>
	</div>
</div>
