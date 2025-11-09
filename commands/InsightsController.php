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

use app\math\ComsignShares;
use app\models\Account;
use app\models\Invoice;
use app\models\ReportQuery;
use app\models\Stream;
use app\models\Team;
use app\widgets\TextTable;
use yii\console\Controller;
use yii\db\ActiveQuery;
use yii\db\Query;

class InsightsController extends Controller
{
	public function actionSummary(): void
	{
		echo TextTable::widget([
			'rows' => (new Query())
				->select([
					'*',
					'adspect_reg2sale' => 'round(adspect_payers / total_accounts, 2)',
					'comsign_reg2sale' => 'round(comsign_payers / total_accounts, 2)',
					'mean_streams_per_payer' => 'round(total_streams / total_payers, 1)',
					'100_streams_boost' => 'greatest(total_streams - total_payers * 100, 0)',
				])
				->from(['a' => $this->getAccountInsights()])
				->innerJoin(['i' => $this->getInvoiceInsights()], 'true')
				->innerJoin(['s' => $this->getStreamInsights()], 'true')
				->one(),
		]);
	}

	private function getAccountInsights(): ActiveQuery
	{
		return Account::find()
			->asArray()
			->select([
				'total_accounts' => 'count(*)',
				'first_lead' => 'from_unixtime(min(created_at))',
				'days_since_first_lead' => 'to_days(now()) - to_days(from_unixtime(min(created_at)))',
				'active_adspect_accounts' => 'count(if(expires > unix_timestamp(), true, null))',
				'active_comsign_accounts' => 'count(if(expires_comsign > unix_timestamp(), true, null))',
				'leads_per_month' => 'round(count(*) / (to_days(now()) - to_days(from_unixtime(min(created_at)))) * 30)',
			]);
	}

	public function actionAccount(): void
	{
		echo TextTable::widget([
			'rows' => $this->getAccountInsights()->one(),
		]);
	}

	private function getInvoiceInsights(): ActiveQuery
	{
		return Invoice::find()
			->asArray()
			->select([
				'paid_invoices' => 'count(*)',
				'total_payers' => 'count(distinct account_id)',
				'adspect_payers' => 'count(distinct if(plan, account_id, null))',
				'comsign_payers' => 'count(distinct if(comsign_plan, account_id, null))',
				'invoices_per_payer' => 'round(count(*) / count(distinct account_id), 1)',
				'revenue' => 'round(sum(receipt), 0)',
				'average_bill' => 'round(avg(receipt), 0)',
				'revenue_per_payer' => 'round(sum(receipt) / count(distinct account_id), 0)',
			])
			->where(['not', ['paid' => null]]);
	}

	public function actionInvoice(): void
	{
		echo TextTable::widget([
			'rows' => $this->getInvoiceInsights()->one(),
		]);
	}

	private function getStreamInsights(): ActiveQuery
	{
		return Stream::find()
			->asArray()
			->select([
				'total_streams' => 'count(*)',
				'active_streams' => 'count(if(archived_at is null, true, null))',
				'archived_streams' => 'count(archived_at)',
			]);
	}

	public function actionStream(): void
	{
		echo TextTable::widget([
			'rows' => $this->getStreamInsights()->one(),
		]);
	}

	public function actionRevenue(int $limit = 6): void
	{
		$rows = Invoice::find()
			->asArray()
			->select([
				'month' => "date_format(from_unixtime(paid), '%Y-%m')",
				'days' => 'max(dayofmonth(least(last_day(from_unixtime(paid)), now())))',
				'invoices' => 'count(*)',
				'adspect_revenue' => 'sum(adspect_amount)',
				'comsign_revenue' => 'sum(comsign_amount)',
			])
			->where(['not', ['paid' => null]])
			->groupBy(['month'])
			->orderBy(['month' => SORT_DESC])
			->limit($limit)
			->all();

		foreach ($rows as &$row) {
			$comsignRevenue = new ComsignShares($row['comsign_revenue'], 2);
			$adspectShare = $comsignRevenue->getShare('adspect');
			$row['comsign_revenue'] = sprintf('%s / %s', $comsignRevenue->getShare('adspect'), $comsignRevenue);
			$row['daily_income'] = $adspectShare->add($row['adspect_revenue'])->div($row['days']);
			$row = [
				$row['month'],
				$row['adspect_revenue'],
				$row['comsign_revenue'],
				$row['daily_income'],
			];
		}

		echo TextTable::widget([
			'headers' => ['Month', 'XBilling Revenue', 'Comsign Revenue', 'Daily Income'],
			'rows' => $rows,
		]);
	}

	public function actionTopDays(int $limit = 10): void
	{
		$rows = Invoice::find()
			->asArray()
			->select([
				'date' => 'cast(from_unixtime(paid) as date)',
				'invoices' => 'count(*)',
				'revenue' => 'sum(adspect_amount)',
			])
			->where(['not', ['paid' => null]])
			->groupBy(['date'])
			->orderBy(['revenue' => SORT_DESC])
			->limit($limit)
			->all();

		echo TextTable::widget([
			'headers' => ['Date', 'Invoices', 'XBilling Revenue'],
			'rows' => $rows,
		]);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
