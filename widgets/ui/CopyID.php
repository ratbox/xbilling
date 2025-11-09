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

use Yii;
use yii\base\InvalidConfigException;
use yii\helpers\Html;

class CopyID extends CopyButton
{
	public $length;

	public function init(): void
	{
		parent::init();
		if (!is_int($this->length)) {
			throw new InvalidConfigException('The "length" property must be a string.');
		}
	}

	// TODO: this code needs rewriting
	public function run(): string
	{
		$data = $this->data;
		// TODO: remove 'userdata: NULL' after migrating to ReplacingMergeTree
		if ($data === '' || $data === 'userdata: NULL') {
			return Html::tag('span', '&ndash;', [
				'class' => 'text-light',
			]);
		}
		$this->content = Html::encode(Yii::$app->formatter->asTruncatedString($data, $this->length));
		if (mb_strlen($data) >= 10) {
			$this->options['class'][] = 'text-xs';
		}
		return parent::run();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
