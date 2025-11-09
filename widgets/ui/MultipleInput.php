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

use unclead\multipleinput\MultipleInput as UncleadMultipleInput;

class MultipleInput extends UncleadMultipleInput
{
	public $iconSource = self::ICONS_SOURCE_FONTAWESOME;
	public $iconMap = [
		self::ICONS_SOURCE_FONTAWESOME => [
			'drag-handle' => 'fas fa-ellipsis-v',
			'remove'      => 'fas fa-trash-alt',
			'add'         => 'fas fa-square-plus',
			'clone'       => 'far fa-clone',
		],
	];
	public $cloneButton = false;
	public $addButtonOptions = [
		'class' => 'text-center text-primary',
	];
	public $removeButtonOptions = [
		'class' => 'text-center text-danger',
	];
	public $cloneButtonOptions = [
		'class' => 'text-center',
	];
}

/*
 * vim: ts=4 sw=4 noet
 */
