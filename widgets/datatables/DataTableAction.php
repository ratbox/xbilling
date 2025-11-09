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

use app\web\Action;

abstract class DataTableAction extends Action
{
	public $allowedMethods = ['GET'];
	public $scenario = 'index';

	abstract protected function loadModels(): array;

	public function init(): void
	{
		parent::init();

		if (!is_string($this->scenario)) {
			throw new InvalidConfigException('The "scenario" property must be a string.');
		}
	}

	public function run()
	{
		$models = $this->loadModels();

		foreach ($models as &$model) {
			$model->scenario = $this->scenario;
			$model = $model->toArray(); // TODO: getAttributes(activeAttributes())?
		}

		return ['data' => $models];
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
