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

use app\validators\CountryCodeListValidator;
use yii\web\JsExpression;

class CountryListInput extends ListInput
{
	public $pluginOptions = [
		'multiple' => true,
		'tags' => false,
		'allowClear' => true,
	];

	public function init(): void
	{
		$this->data = CountryCodeListValidator::map();
		// https://select2.org/dropdown#templating
		$templateResult = <<<'javascript'
			function (state) {
				if (!state.id) {
					return state.text;
				}
				return $("<span><i class=\"fi fi-" + state.id.toLowerCase() + "\"></i>&ensp;" + state.text + "</span>");
			}
javascript;
		$this->pluginOptions['templateResult'] = new JsExpression($templateResult);
		parent::init();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
