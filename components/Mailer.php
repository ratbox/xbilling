<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\components;

use Yii;
use yii\swiftmailer\Mailer as SwiftMailer;
use yii\swiftmailer\Message;

class Mailer extends SwiftMailer
{
	public $outbox = 'outbox';
	public $from;

	public function pushMessage(Message $message): void
	{
		$message = serialize($message);
		Yii::$app->redis->rpush($this->outbox, $message);
	}

	public function popMessage(): ?Message
	{
		$message = Yii::$app->redis->lpop($this->outbox);
		return $message ? unserialize($message) : null;
	}

	public function getOutboxSize(): int
	{
		return (int)Yii::$app->redis->llen($this->outbox);
	}

	public function compose($view = null, array $params = [])
	{
		$this->view->params = $params;
		$message = parent::compose($view, $params);
		if ($this->from) {
			$message = $message->setFrom($this->from);
		}
		return $message;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
