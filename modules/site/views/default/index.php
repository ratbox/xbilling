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

$this->title = Module::t('site', 'Cloak Google, Facebook, TikTok, Bing, X, and many more');
$css = <<<'css'
	.bg-light-tint {
		background: #f7f9fb;
		background-image: linear-gradient(to bottom, rgba(241, 235, 255, 0.4), rgba(217, 239, 255, 0.4));
	}
css;
$this->registerCss($css);

//echo $this->render('_index-banner');

?>
<?= $this->render('_top') ?>
<?= $this->render('_product') ?>
<?= $this->render('_comsign') ?>
<?= $this->render('_x') ?>
<?= $this->render('_pricing') ?>
<?= $this->render('_faq') ?>
<?= $this->render('_cta') ?>
<?= $this->render('_partners') ?>
