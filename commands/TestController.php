<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\commands;

use app\helpers\Console;
use app\math\Add;
use app\math\ComsignShares;
use app\math\Multiply;
use app\math\Number;
use app\math\Shares;
use yii\console\Controller;

class TestController extends Controller
{
	public function actionError(): void
	{
		echo 1 / 0;
	}

	public function actionRound(float $number, int $decimals = 0): void
	{
		$number = (string)$number;
		$number = new Number($number, (int)strpos(strrev($number), '.'));
		Console::output("round({$number}, {$decimals}) = " . $number->round($decimals));
	}

	public function actionFormula(): void
	{
		$expression = new Add(0, [
			'Upgrade' => null,
			new Multiply(0, [
				3,
				new Add(0, [
					'XBilling' => null,
					'Comsign' => null,
				]),
			]),
			'Balance' => null,
		]);
		Console::output($expression->getExpression());
		$formula = $expression
			->assignVariables([
				'Upgrade' => '107',
				'XBilling' => '499',
				'Comsign' => '299',
				'Balance' => '-50',
			])
			->evaluate()
			->getExpression();
		if (!is_string($formula)) {
			$formula = $formula->getBody();
		}
		Console::output("$formula = $expression");
	}

	public function actionShares(string $amount = null): void
	{
		$shares = new Shares(null, 2, [
			'adspect' => [
				'personal' => '499',
				'upgrade' => '56',
				'extra_accounts' => '100',
			],
			'comsign' => new ComsignShares('299', 2),
		]);
		Console::output("Total = $shares");
		Console::outputJson($shares->toArray());
		if (isset($amount)) {
			$shares->set($amount);
			Console::output("\nSet($amount) = $shares");
			Console::outputJson($shares->toArray());
		}
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
