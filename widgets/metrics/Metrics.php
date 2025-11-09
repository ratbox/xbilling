<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\metrics;

use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class Metrics extends Widget
{
	public $sections;
	public $data;
	public $sectionClass = 'col-6 col-lg-3';

	public function init(): void
	{
		parent::init();
		if (!ArrayHelper::isIndexed($this->sections)) {
			throw new InvalidConfigException('The "sections" property must be an indexed array.');
		}
		if (isset($this->data) && !ArrayHelper::isAssociative($this->data)) {
			throw new InvalidConfigException('The "data" property must be an associative array.');
		}
		if (!is_string($this->sectionClass)) {
			throw new InvalidConfigException('The "sectionClass" property must be a string.');
		}
	}

	public function run(): string
	{
		$sections = $this->sections;
		$data = $this->data;
		foreach ($sections as &$section) {
			if (isset($section['value'])) {
				$value = $section['value'];
			} else {
				if (isset($data, $section['name'])) {
					$value = $data[$section['name']];
				}
				$value ??= '--';
			}
			if ($section['encode'] ?? true) {
				$value = Html::encode($value, false);
			}
			$section['value'] = $value;
			unset($value);
		}
		AssetBundle::register($this->view);
		return $this->render('metrics', [
			'sections' => $sections,
			'sectionClass' => $this->sectionClass,
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
