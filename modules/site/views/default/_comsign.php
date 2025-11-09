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
	.safepages {
		display: table;
		margin: auto;
	}
	.safepages div {
		display: table;
	}
	.safepages div:first-child {
		padding-right: 100px;
	}
	.safepages div + div {
		margin-top: -200px;
		padding-left: 100px;
	}
	.safepages img {
		border-radius: 3px;
		box-shadow: 0px 3px 5px rgba(0, 0, 0, 0.15);
		max-height: 250px;
		max-width: 100%;
	}
css;
$this->registerCss($css);

?>
<div class="container py-4">
	<div class="row align-items-center py-5">
		<div class="col-12 col-lg-6 text-center text-lg-left text-md">
			<h2 class="my-3">
				<?= Html::encode(Yii::t('comsign', 'Safe Page Generator')) ?>
			</h2>
			<div class="pb-3">
				<?= Module::t('site', 'XBilling comes with a built-in AI safe page generator by {0} designed specifically for getting cloaked campaigns approved.  Forget about tedious manual safe page creation&ndash;go full auto.',
					Html::a('Comsign', '@comsign', [
						'rel' => 'noopener',
						'target' => '_blank',
					])) ?>
			</div>
			<div class="d-table m-auto pb-4">
				<div class="d-flex flex-column flex-sm-row justify-content-start my-3">
					<?= Html::a(Module::t('site', 'Try Live Demo') . '&ensp;<i class="fas fa-angle-right"></i>', '@clients/comsign', [
						'class' => 'btn btn-lg text-center btn-primary px-4 mx-3 mt-3',
						'target' => '_blank',
					]) ?>
					<?= Docs::widget([
						'uri' => 'comsign.html',
						'content' => Module::t('site', 'More Information') . '&ensp;<i class="fas fa-angle-right"></i>',
						'options' => [
							'class' => 'btn btn-lg text-center btn-outline-secondary bg-white px-4 mx-3 mt-3',
						],
					]) ?>
				</div>
			</div>
		</div>
		<div class="col-12 col-lg-6">
			<div class="safepages p-4">
				<div>
					<img class="safepage" src="/img/main/sp1.jpeg">
				</div>
				<div>
					<img class="safepage" src="/img/main/sp2.jpeg">
				</div>
			</div>
		</div>
	</div>
</div>
