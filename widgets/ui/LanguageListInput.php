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

use app\validators\LanguageTagValidator;
use yii\web\JsExpression;

class LanguageListInput extends ListInput
{
	public $pluginOptions = [
		'multiple' => true,
		'tags' => true,
		'allowClear' => true,
	];

	public function init(): void
	{
		$this->data = LanguageTagValidator::map();
		parent::init();
	}

	public function run()
	{
		if ($this->hasModel()) {
			$attribute = $this->attribute;
			$values = $this->model->$attribute;
			if (is_array($values)) {
				foreach ($values as $value) {
					$this->data[$value] ??= $value;
				}
			}
			$id = $this->options['id'];
			$createTag = <<<javascript
				function (params) {
					const term = $.trim(params.term);
					if (term !== "") {
						let exists = false;
						$("#$id option").each(function () {
							if ($(this).val() === term) {
								exists = true;
								return false;
							}
						});
						if (!exists) {
							return {
								newTag: true,
								id: term,
								text: term,
							};
						}
					}
					return null;
				}
javascript;
			$this->pluginOptions['createTag'] = new JsExpression($createTag);
		}
		return parent::run();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
