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
use app\models\Account;
use Yii;
use yii\console\Controller;
use yii\console\widgets\Table;

class MailController extends Controller
{
	public function actionNewsletterSummary()
	{
		$headers = ['Language', 'Total Sent', 'Delivered', 'Bounced'];
		$rows = [
			['en_US', 4017, 3992],
			['ru_RU', 9122, 9009],
		];
		$total = ['Total', 0, 0, 0];

		foreach ($rows as &$row) {
			$row[] = $row[1] - $row[2];
			$total[1] += $row[1];
			$total[2] += $row[2];
			$total[3] += $row[3];
		}

		$rows[] = $total;

		echo Table::widget(compact('headers', 'rows'));
	}

	public function actionOutbox()
	{
		Console::output(Yii::$app->mailer->outboxSize);
	}

	public function actionSend()
	{
		$message = Yii::$app->mailer->popMessage();

		if (isset($message)) {
			$message->send();
			Console::output('Sent');
		}
	}

	public function actionPush(string $to, string $view, string $subject)
	{
		$account = Account::findIdentity($to);

		if (isset($account)) {
			Yii::$app->mailer->pushMessage($account->composeMessage($view, $subject));
		} else {
			Console::error('Account not found: ' . $to);
		}
	}

	public function actionMass(string $view, string $subject, string $language = '', string $expired = '', array $params = [])
	{
		$accounts = Account::find();

		if ($language) {
			$accounts->where(['language' => 'ru-RU']);
		}
		if ($expired) {
			$accounts->andWhere(['<=', 'expires', strtotime('-2 weeks')]);
		}

		foreach ($accounts->all() as $account) {
			Yii::$app->mailer->pushMessage($account->composeMessage($view, $subject, $params));
		}

		Console::outputf('%d messages queued', $accounts->count());
	}

	public function actionTest(string $to, string $view, string $subject)
	{
		Yii::$app->mailer->compose($view)
			->setTo($to)
			->setSubject($subject)
			->send();
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
