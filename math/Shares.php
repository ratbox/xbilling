<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\math;

use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;

class Shares extends Number
{
	private $shares;
	private $total;

	public function __construct($number, int $decimals, array $shares)
	{
		if (empty($shares) || !ArrayHelper::isAssociative($shares)) {
			throw new InvalidConfigException('Shares must be constructed from a non-empty associative array.');
		}
		$total = new Number(0, $decimals);
		foreach ($shares as &$share) {
			if (is_array($share)) {
				$share = new self(null, $decimals, $share);
			}
			$total->add($share);
		}
		parent::__construct($number ?? $total, $decimals);
		$this->shares = $shares;
		$this->total = $total;
	}

	public function getShare(string $name): Number
	{
		$share = $this->shares[$name];
		if ($share instanceof Number) {
			$share = clone $share;
		} else {
			$share = new Number($share, $this->decimals);
		}
		return $share->mul($this->number)->div($this->total);
	}

	public function toArray(): array
	{
		$shares = $this->shares;
		foreach ($shares as $name => &$share) {
			$share = $this->getShare($name);
			if ($share instanceof self) {
				$share = $share->toArray();
			} else {
				$share = (string)$share;
			}
		}
		return $shares;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
