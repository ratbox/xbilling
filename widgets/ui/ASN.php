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

use yii\base\Widget;
use yii\helpers\Html;

class ASN extends Widget
{
	public $asn;

	public function run(): string
	{
		$asn = (int)$this->asn;
		if ($asn === 0) {
			return Html::tag('span', '&ndash;', [
				'class' => 'text-light',
			]);
		}
		$asn = "AS$asn";
		return Html::a($asn, "https://ipinfo.io/$asn", [
			'class' => 'text-nowrap text-monospace text-reset',
			'target' => '_blank',
			'rel' => 'noopener noreferrer',
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
