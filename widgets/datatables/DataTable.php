<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\datatables;

use app\widgets\ui\Table;
use Yii;
use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;

class DataTable extends Table
{
	public $pluginOptions = null;

	public function init(): void
	{
		parent::init();
		if (isset($this->pluginOptions) && !ArrayHelper::isAssociative($this->pluginOptions)) {
			throw new InvalidConfigException('The "pluginOptions" property must be an associative array.');
		}
	}

	public function run(): string
	{
		$options = $this->options;
		$options['id'] ??= uniqid();
		$pluginOptions = [
			'autoWidth' => false,
			'info' => true,
			'ordering' => true,
			'paging' => true,
			'pageLength' => 50,
			'processing' => true,
			'scrollX' => true,
			'searching' => true,
			'stateSave' => true,
			'stateDuration' => 0,
		];
		if (isset($this->pluginOptions)) {
			$pluginOptions = ArrayHelper::merge($pluginOptions, $this->pluginOptions);
		}
		if (Yii::$app->language === 'ru-RU') {
			$pluginOptions['language']['url'] = '//cdn.datatables.net/plug-ins/1.10.20/i18n/Russian.json';
		}
		$tableId = Json::htmlEncode($options['id']);
		$pluginOptions = Json::htmlEncode($pluginOptions);
		$view = $this->view;
		AssetBundle::register($view);
		$view->registerJs("initializeDataTable($tableId, $pluginOptions);");
		return parent::run();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
