<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

use app\web\ErrorHandler;
use yii\helpers\Html;

if (isset($message)) {
	$message = Yii::t('yii', $message);
	$this->title = $message;
} else {
	$this->title = Yii::t('app', 'Error');
}

if (ErrorHandler::isCritical($exception)) {
	$class = 'text-danger';
	$extraMessage = 'We have been notified of the issue and will resolve it shortly.';
	$trace = $exception->getTraceAsString();
	$trace = Yii::$app->security->encryptByPassword($trace, $_ENV['HMAC_SECRET']);
	$trace = base64_encode($trace);
	$trace = implode("\n", str_split($trace, 80));
} else {
	$class = 'text-warning';
}

?>
<div class="error-page text-center py-5">
	<?= Html::tag('span', Html::encode(Yii::$app->response->statusCode), [
		'class' => ['headline', 'w-100', $class],
	]) ?>
	<div>
		<h3 class="text-body">
		<?php if (isset($message)): ?>
			<?= Html::encode($message) ?>
		<?php else: ?>
			¯\_(ツ)_/¯
		<?php endif ?>
		</h3>
	<?php if (isset($extraMessage)): ?>
		<?= Html::encode(Yii::t('app', $extraMessage)) ?>
	<?php endif ?>
	<?php if (isset($trace)): ?>
		<p>
			<?= Html::encode(Yii::t('app', 'If you reach out to us about it, please copy-paste this snippet:')) ?>
		</p>
		<?= Html::tag('pre', Html::encode($trace), [
			'class' => 'text-muted',
			'data' => [
				'copy' => $trace,
				'toggle' => 'tooltip',
				'placement' => 'bottom',
			],
			'style' => 'white-space: initial !important;',
			'title' => Yii::t('app', 'Copy error signature'),
		]) ?>
	<?php endif ?>
	</div>
</div>
