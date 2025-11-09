<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling cloud anti-fraud software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\datatables;

use yii\base\InvalidConfigException;
use yii\base\Model;

class ModelDataTable extends DataTable
{
	public $modelClass;
	public $scenario;

	public function init(): void
	{
		parent::init();

		$modelClass = $this->modelClass;

		if (!is_string($modelClass) || !class_exists($modelClass)) {
			throw new InvalidConfigException('The "modelClass" property must be a fully qualified name of an existing class.');
		}
		if (!is_string($this->scenario)) {
			throw new InvalidConfigException('The "scenario" property must be a string.');
		}

		$model = $modelClass::instance();

		if (!$model instanceof Model) {
			throw new InvalidConfigException('The "modelClass" property must be a class that extends yii\base\Model.');
		}

		$model->scenario = $this->scenario;

		$thead = [];
		$columns = [];

		foreach ($model->activeAttributes() as $attribute) {
			$header = $model->getAttributeLabel($attribute);
			$tooltip = $model->getAttributeHint($attribute);

			if ($tooltip !== '') {
				$header = [
					$header . '<sup>?</sup>',
					[
						'title' => $tooltip,
						'data-toggle' => 'tooltip',
					],
				];
			}

			$thead[] = $header;
			$columns[] = [
				'data' => [
					'_' => $attribute . '._',
					'sort' => $attribute . '.sort',
					'filter' => $attribute . '.filter',
				],
			];
		}

		$this->thead = $thead;
		$this->pluginOptions['columns'] = $columns;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
