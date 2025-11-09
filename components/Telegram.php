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

use app\widgets\TextTable;
use TelegramBot\Api\BotApi;
use Throwable;
use Yii;
use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Json;

class Telegram extends Component
{
	public $token;
	public $chats;
	public $queue = 'telegram_queue';
	public $bot;

	public function init(): void
	{
		parent::init();
		if (!is_string($this->token)) {
			throw new InvalidConfigException('The "token" property must be a string.');
		}
		if (!ArrayHelper::isAssociative($this->chats)) {
			throw new InvalidConfigException('The "chats" property must be an associative array.');
		}
		if (!is_string($this->queue)) {
			throw new InvalidConfigException('The "queue" property must be a string.');
		}
		$this->bot = new BotApi($this->token);
	}

	public function getChat($chat = 'default')
	{
		return $this->chats[$chat] ?? $chat;
	}

	public function setDefaultChat($chat)
	{
		$this->chats['default'] = $this->getChat($chat);
	}

	public function createMessage($chat = 'default')
	{
		return new class($this, $chat) {
			public $token;
			public $chat;
			public $text;
			private $telegram;

			public function __construct(Telegram $telegram, $chat)
			{
				$this->token = $telegram->token;
				$this->chat = $telegram->getChat($chat);
				$this->text = '';
				$this->telegram = $telegram;
			}

			public function raw(string $raw): self
			{
				$this->text .= $raw;
				return $this;
			}

			public function text(string $text): self
			{
				$this->text .= Html::encode($text);
				return $this;
			}

			public function eol(): self
			{
				$this->text .= "\n";
				return $this;
			}

			public function printf(string $format, ...$args): self
			{
				return $this->text(sprintf($format, ...$args));
			}

			public function __call(string $name, array $args): self
			{
				$this->text .= Html::$name(...$args);
				return $this;
			}

			public function table(array $config): self
			{
				$table = TextTable::widget($config);
				$this->text .= Html::tag('pre', Html::encode($table));
				return $this;
			}

			public function isEmpty(): bool
			{
				return $this->text === '';
			}

			public function send(): void
			{
				if (!$this->isEmpty()) {
					$this->telegram->send($this);
				}
			}

			public function enqueue(): void
			{
				if (!$this->isEmpty()) {
					$this->telegram->enqueue($this);
				}
			}
		};
	}

	public function send($message): void
	{
		if ($message->text !== '') {
			$bot = new BotApi($message->token);
			$bot->sendMessage($message->chat, $message->text, 'HTML');
		}
	}

	public function enqueue($message): void
	{
		if ($message->text !== '') {
			$message = Json::encode($message);
			Yii::$app->redis->rpush($this->queue, $message);
		}
	}

	public function getQueueSize(): int
	{
		$size = Yii::$app->redis->llen($this->queue);
		return isset($size) ? (int)$size : 0;
	}

	public function sendFromQueue(): void
	{
		$message = Yii::$app->redis->lpop($this->queue);
		if (is_string($message)) {
			$message = Json::decode($message, false);
			try {
				$this->send($message);
			} catch (Throwable $e) {
				$this->enqueue($message);
				throw $e;
			}
		}
	}

	public function clearQueue(): void
	{
		Yii::$app->redis->del($this->queue);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
