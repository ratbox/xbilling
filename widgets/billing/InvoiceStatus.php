<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\billing;

use app\models\Invoice;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class InvoiceStatus extends Widget
{
	public $invoice;
	public $options = [];

	public function init(): void
	{
		parent::init();
		if (!($this->invoice instanceof Invoice)) {
			throw new InvalidConfigException('The "invoice" property must be an instance of Invoice.');
		}
		if (!empty($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
	}

	public function run(): string
	{
		$invoice = $this->invoice;
		if ($invoice->isFullyPaid()) {
			$status = 'Paid';
			$class = 'bg-success';
		} elseif ($invoice->hasPaymentError()) {
			$status = 'Error';
			$class = 'bg-danger';
		} elseif ($invoice->isProcessing()) {
			$status = 'Processing';
			$class = 'bg-primary';
		} elseif ($invoice->isUnderpaid()) {
			$status = 'Underpaid';
			$class = 'bg-warning';
		} else {
			$status = 'Unpaid';
			$class = 'bg-warning';
		}
		$options = [
			'class' => ['pill', 'text-nowrap', 'text-xs', 'text-uppercase', 'font-weight-bold', $class],
		];
		if (!empty($this->options)) {
			$options = ArrayHelper::merge($options, $this->options);
		}
		return Html::tag('span', Html::encode(Yii::t('invoice', $status)), $options);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
