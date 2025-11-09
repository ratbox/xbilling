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
use Throwable;
use Yii;
use yii\console\Controller;

class TelegramController extends Controller
{
	public function actionChats()
	{
		foreach (Yii::$app->telegram->chats as $chat => $id) {
			Console::outputf('%s: %s', $chat, $id);
		}
	}

	public function actionSend(string $text, $chat = 'default')
	{
		Yii::$app->telegram->createMessage($chat)
			->text($text)
			->send();
	}

	public function actionEnqueue(string $text, $chat = 'default')
	{
		Yii::$app->telegram->createMessage($chat)
			->text($text)
			->enqueue();
	}

	public function actionGetQueueSize()
	{
		Console::output(Yii::$app->telegram->queueSize);
	}

	public function actionSendFromQueue()
	{
		try {
			Yii::$app->telegram->sendFromQueue();

		} catch (Throwable $e) {
			// Just log the error lest they pile up in the Telegram bot queue
			Yii::error($e->getMessage());
		}
	}

	public function actionClearQueue()
	{
		Yii::$app->telegram->clearQueue();
	}

	public function actionGetUpdates()
	{
		$updates = Yii::$app->telegram->bot->getUpdates();
		Console::output($updates);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
