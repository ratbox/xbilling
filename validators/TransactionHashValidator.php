<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\validators;

use Yii;
use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;
use yii\validators\Validator;

class TransactionHashValidator extends Validator
{
	public $methodMap = [
		'{tronscan\.org/#/transaction/([[:xdigit:]]+)\b}i' => 'USDT TRC-20',
		'{\b0x([[:xdigit:]]{40,})\b}i'                     => 'USDT ERC-20',
		'{\b([[:xdigit:]]{40,})\b}'                        => 'USDT TRC-20',
	];
	public $methodAttribute = null;

	public function init(): void
	{
		parent::init();
		if (!ArrayHelper::isAssociative($this->methodMap)) {
			throw new InvalidConfigException('The "methodMap" property must be an associative array.');
		}
		if (isset($this->methodAttribute) && !is_string($this->methodAttribute)) {
			throw new InvalidConfigException('The "methodAttribute" property must be a string.');
		}
	}

	public function validateAttribute($model, $attribute): void
	{
		$value = $model->$attribute;
		if (!is_string($value)) {
			$model->addError($attribute, Yii::t('validators', 'Invalid value type: {0}.', gettype($value)));
			return;
		}
		$methodAttribute = $this->methodAttribute;
		foreach ($this->methodMap as $regex => $method) {
			if (preg_match($regex, $value, $m)) {
				$hash = $m[1];
				if (isset($methodAttribute) && $this->isEmpty($model->$methodAttribute)) {
					$model->$methodAttribute = $method;
				}
				break;
			}
		}
		if (!isset($hash)) {
			$model->addError($attribute, Yii::t('validators', 'Transaction hash must consist of 64 hexadecimal digits.'));
			return;
		}
		$length = strlen($hash);
		if ($length !== 64) {
			$model->addError($attribute, Yii::t('validators', 'Transaction hash length must be 64 characters ({0} entered).', $length));
			return;
		}
		$model->$attribute = strtolower($hash);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
