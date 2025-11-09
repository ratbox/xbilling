<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\models;

use Yii;
use yii\base\Model;

class SearchForm extends Model
{
	public $id;

	public function rules(): array
	{
		return [
			['id', 'string'],
			['id', 'required'],
		];
	}

	public function attributeLabels(): array
	{
		return [
			'id' => Yii::t('search', 'Search products, invoices, transactions'),
		];
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
