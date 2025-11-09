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

use yii\bootstrap4\ActiveForm as YiiActiveForm;

class ActiveForm extends YiiActiveForm
{
	public $fieldClass = ActiveField::class;
	public $fieldConfig = [
		'horizontalCssClasses' => [
			'label' => 'col-md-3 col-form-label-sm form-check-label text-md-right',
			'offset' => 'offset-md-3',
			'wrapper' => 'col-md-9',
			'error' => '',
			'hint' => '',
		],
	];
	public $enableAjaxValidation = true;
	public $enableClientScript = true;
	public $enableClientValidation = false;
	public $successCssClass = '';
	public $validateOnBlur = false;
	public $validateOnChange = false;
	public $validateOnSubmit = true;
}

/*
 * vim: ts=4 sw=4 noet
 */
