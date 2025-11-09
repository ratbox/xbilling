<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\ui;

use DateTime;
use DateTimeZone;
use kartik\daterange\DateRangePicker as KartikDateRangePicker;
use Yii;
use yii\base\InvalidConfigException;

class DateRangePicker extends KartikDateRangePicker
{
	public $i18n = [
		'class' => 'yii\i18n\PhpMessageSource',
		'basePath' => '@app/messages',
		'forceTranslation' => true,
	];
	public $containerTemplate = <<<'html'
		<div class="kv-drp-dropdown">
			<input type="text" readonly class="form-control form-control-sm text-monospace range-value" value="{value}">
		</div>
		{input}
html;
	public $timeZoneAttribute = null;

	public function init(): void
	{
		$this->language = Yii::$app->language;
		parent::init();
		if (isset($this->timeZoneAttribute) && !is_string($this->timeZoneAttribute)) {
			throw new InvalidConfigException('The "timeZoneAttribute" property must be a string.');
		}
	}

	protected function getRangeValue($type = ''): string
	{
		$value = parent::getRangeValue($type);
		if (is_int($value)) {
			if ($this->hasModel() && isset($this->timeZoneAttribute)) {
				$timeZone = $this->model->getAttribute($this->timeZoneAttribute);
			} else {
				$timeZone = Yii::$app->timeZone;
			}
			$timeZone = new DateTimeZone($timeZone);
			$dateTime = new DateTime('now', $timeZone);
			$dateTime->setTimestamp($value);
			$value = $dateTime->format($this->_format);
		}
		return $value;
	}

	public function run()
	{
		$this->view->registerCss('.ranges li { font-weight: 500; }', [], 'DateRangePicker');
		return parent::run();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
