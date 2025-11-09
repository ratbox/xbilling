<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

if (!$enabled) {
	$class = 'disabled';
} elseif ($promo) {
	$class = 'bg-blue-gradient';
} else {
	$class = '';
}

?>
<div class="card plan mb-0 <?= $class ?>">
<?php if (isset($ribbon)): ?>
	<div class="ribbon-wrapper ribbon-lg">
		<div class="ribbon bg-yellow">
			<?= $ribbon ?>
		</div>
	</div>
<?php endif ?>

<?php if ($horizontal): ?>
	<div class="card-body">
		<div class="row align-items-center_">
			<div class="col-12 col-lg-4">
				<?= $this->render('_header', compact('name', 'promo', 'price', 'newPrice', 'description', 'horizontal')) ?>
			</div>
			<div class="col-12 col-lg-5 mt-3 mt-lg-0">
				<?= $this->render('_body', compact('promo', 'features', 'newFeatures')) ?>
			</div>
			<div class="col-12 col-lg-3 d-flex flex-column justify-content-between mt-3 mt-lg-0">
				<?= $this->render('_footer', compact('warnings', 'footer', 'promo', 'enabled')) ?>
			</div>
		</div>
	</div>
<?php else: ?>
	<div class="card-body h-100">
		<div class="d-flex flex-column h-100">
			<div>
				<?= $this->render('_header', compact('name', 'promo', 'price', 'newPrice', 'description', 'horizontal')) ?>
			</div>
			<div class="flex-grow-1 mt-3">
				<?= $this->render('_body', compact('promo', 'features', 'newFeatures')) ?>
			</div>
			<div class="mt-3">
				<?= $this->render('_footer', compact('warnings', 'footer', 'promo', 'enabled')) ?>
			</div>
		</div>
	</div>
<?php endif ?>
</div>
