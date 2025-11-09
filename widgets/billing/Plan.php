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

use app\math\FiatAmount;
use app\models\Invoice;
use Yii;
use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class Plan extends Widget
{
	public $invoice = null;
	public $name;
	public $promo = false;
	public $ribbon;
	public $price;
	public $newPrice = null;
	public $description;
	public $features;
	public $newFeatures = null;
	public $warnings = null;
	public $footer = null;
	public $enabled = true;
	public $horizontal = false;
	public $options = null;

	public function init(): void
	{
		parent::init();
		if (isset($this->invoice) && !($this->invoice instanceof Invoice)) {
			throw new InvalidConfigException('The "invoice" property must be an instance of Invoice.');
		}
		if (!is_string($this->name)) {
			throw new InvalidConfigException('The "name" property must be a string.');
		}
		if (!is_bool($this->promo)) {
			throw new InvalidConfigException('The "promo" property must be a boolean.');
		}
		if (isset($this->ribbon) && !is_string($this->ribbon)) {
			throw new InvalidConfigException('The "ribbon" property must be a string.');
		}
		if (!($this->price instanceof FiatAmount)) {
			if (is_numeric($this->price)) {
				$this->price = new FiatAmount($this->price);
			} else {
				throw new InvalidConfigException('The "price" property must be numeric or an instance of FiatAmount.');
			}
		}
		if (isset($this->newPrice) && !($this->newPrice instanceof FiatAmount)) {
			throw new InvalidConfigException('The "newPrice" property must be an instance of FiatAmount.');
		}
		if (!is_string($this->description)) {
			throw new InvalidConfigException('The "description" property must be a string.');
		}
		if (!ArrayHelper::isIndexed($this->features)) {
			throw new InvalidConfigException('The "features" property must be an indexed array.');
		}
		if (isset($this->newFeatures) && !ArrayHelper::isIndexed($this->newFeatures)) {
			throw new InvalidConfigException('The "newFeatures" property must be an indexed array.');
		}
		if (isset($this->warnings) && !ArrayHelper::isIndexed($this->warnings)) {
			throw new InvalidConfigException('The "warnings" property must be an indexed array.');
		}
		if (isset($this->footer) && !ArrayHelper::isIndexed($this->footer)) {
			throw new InvalidConfigException('The "footer" property must be an indexed array.');
		}
		if (!is_bool($this->enabled)) {
			throw new InvalidConfigException('The "enabled" property must be a boolean.');
		}
		if (!is_bool($this->horizontal)) {
			throw new InvalidConfigException('The "horizontal" property must be a boolean.');
		}
		if (isset($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
	}

	public function run(): string
	{
		if (!$this->enabled) {
			$this->promo = false;
		}
		if ($this->promo) {
			$this->ribbon ??= Html::encode(Yii::t('invoice', 'Promo!'));
		}
		$html = $this->render('plan', [
			'name' => $this->name,
			'promo' => $this->promo,
			'ribbon' => $this->ribbon,
			'price' => $this->price,
			'newPrice' => $this->newPrice,
			'description' => $this->description,
			'features' => $this->features,
			'newFeatures' => $this->newFeatures,
			'warnings' => $this->warnings,
			'footer' => $this->footer,
			'enabled' => $this->enabled,
			'horizontal' => $this->horizontal,
		]);
		if ($this->enabled) {
			$options = [
				'class' => ['d-block', 'font-weight-normal'],
				'style' => 'text-decoration: none !important;',
			];
			if ($this->promo) {
				$options['class'][] = 'text-white';
			} else {
				$options['class'][] = 'text-reset';
			}
			if (!$this->horizontal) {
				$options['class'][] = 'h-100';
			}
			if (isset($this->options)) {
				$options = ArrayHelper::merge($options, $this->options);
			}
			$invoice = $this->invoice;
			if (isset($invoice) && !Yii::$app->user->isGuest) {
				$url = ['invoice/invoice', 'id' => $invoice->invoice_id];
				$options['data']['method'] = 'post';
			} else {
				$url = '@clients/subscription';
			}
			$html = Html::a($html, $url, $options);
		}
		$html = Html::tag('div', $html, [
			'class' => $this->horizontal ? 'col-12 mb-3' : 'col-12 col-lg-4 mb-3',
		]);
		AssetBundle::register($this->view);
		return $html;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
