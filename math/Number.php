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

use JsonSerializable;
use yii\base\InvalidConfigException;

// TODO: BcMath\Number: PHP 8.4+
class Number implements JsonSerializable
{
	protected $number;
	protected $decimals;

	public static function make($number, int $decimals): self
	{
		if ($number instanceof self) {
			return $number;
		}
		return new self($number, $decimals);
	}

	public function __construct($number, int $decimals = 0)
	{
		$this->set($number, $decimals);
	}

	public function set($number, int $decimals = null): self
	{
		$this->number = (string)$number;
		return $this->round($decimals ?? $this->decimals);
	}

	public function setDecimals(int $decimals): self
	{
		if ($decimals < 0) {
			throw new InvalidConfigException('Number of decimal places must be greater than or equal to zero.');
		}
		$this->decimals = $decimals;
		return $this;
	}

	public function copy(): self
	{
		return clone $this;
	}

	public function getValue(): string
	{
		return $this->number;
	}

	public function getValueWithSign(): string
	{
		$string = (string)$this;
		if ($this->gt(0)) {
			$string = "+$string";
		}
		return $string;
	}

	public function __toString(): string
	{
		return $this->number;
	}

	public function jsonSerialize(): string
	{
		return $this->number;
	}

	public function compare($rhs): int
	{
		return bccomp($this->number, (string)$rhs, $this->decimals);
	}

	public function eq($rhs): bool
	{
		return $this->compare($rhs) === 0;
	}

	public function ne($rhs): bool
	{
		return $this->compare($rhs) !== 0;
	}

	public function gt($rhs): bool
	{
		return $this->compare($rhs) > 0;
	}

	public function ge($rhs): bool
	{
		return $this->compare($rhs) >= 0;
	}

	public function lt($rhs): bool
	{
		return $this->compare($rhs) < 0;
	}

	public function le($rhs): bool
	{
		return $this->compare($rhs) <= 0;
	}

	public function add($rhs): self
	{
		$this->number = bcadd($this->number, (string)$rhs, $this->decimals);
		return $this;
	}

	public function sub($rhs): self
	{
		$this->number = bcsub($this->number, (string)$rhs, $this->decimals);
		return $this;
	}

	public function mul($rhs): self
	{
		$this->number = bcmul($this->number, (string)$rhs, $this->decimals);
		return $this;
	}

	public function div($rhs): self
	{
		$this->number = bcdiv($this->number, (string)$rhs, $this->decimals);
		return $this;
	}

	public function pow($rhs): self
	{
		$this->number = bcpow($this->number, (string)$rhs, $this->decimals);
		return $this;
	}

	public function abs(): self
	{
		if ($this->lt(0)) {
			$this->mul(-1);
		}
		return $this;
	}

	// TODO: bcround, bcceil, bcfloor: PHP 8.4+
	public function round(int $decimals = 0): self
	{
		$this->setDecimals($decimals);
		$zeroes = str_repeat('0', $decimals);
		$fixup = "0.{$zeroes}5";
		if ($this->ge(0)) {
			$this->add($fixup);
		} else {
			$this->sub($fixup);
		}
		return $this;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
