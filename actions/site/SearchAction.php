<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\actions\site;

use app\helpers\Html;
use app\models\Account;
use app\models\Invoice;
use app\models\Stream;
use app\validators\TelegramUsernameValidator;
use app\validators\UUIDValidator;
use app\widgets\billing\InvoiceStatus;
use Yii;
use yii\base\Action;
use yii\web\Response;

// TODO: rework the whole results table
class SearchAction extends Action
{
	public function run(string $id = '')
	{
		$user = Yii::$app->user;
		$uuidPattern = UUIDValidator::PATTERN;
		$emailPattern = '[%\w.+_-]+@[%[:alnum:].-]+';
		$telegramPattern = TelegramUsernameValidator::PATTERN;
		$id = trim($id);

		if (preg_match_all("{{$uuidPattern}}", $id, $m)) {
			$uuids = $m[0];
		}
		if (preg_match_all("{{$emailPattern}}", $id, $m)) {
			$emails = $m[0];
		}
		if (preg_match_all("{(?<=\W@|^@){$telegramPattern}}", $id, $m)) {
			$telegrams = $m[0];
		}

		if (empty($uuids) && empty($emails) && empty($telegrams) && strpos($id, '%') !== false) {
			$pattern = $id;
		}

		if (!empty($uuids)) {
			$invoices = Invoice::find()->where(['invoice_id' => $uuids]);
		} elseif (isset($pattern)) {
			$invoices = Invoice::find()->where(['like', 'invoice_id', $pattern, false]);
		} else {
			$invoices = [];
		}
		if (!$user->can('view all invoices') && !empty($invoices)) {
			if ($user->can('view comsign invoices')) {
				$invoices->andWhere(['>', 'comsign_amount', '0']);
			} else {
				$invoices->andWhere(['account_id' => $user->id]);
			}
		}
		if (!empty($invoices)) {
			$invoices = $invoices->all();
		}

		if (!empty($uuids)) {
			$streams = Stream::find()->where(['stream_id' => $uuids]);
		} elseif (isset($pattern)) {
			$streams = Stream::find()->where(['like', 'stream_id', $pattern, false]);
		} else {
			$streams = [];
		}
		if (!$user->can('view all streams') && !empty($streams)) {
			$streams->andWhere(['account_id' => $user->id]);
		}
		if (!empty($streams)) {
			$streams = $streams->all();
		}

		if ($user->can('view accounts')) {
			$accounts = Account::find();
			if (!empty($uuids)) {
				$accounts->where(['account_id' => $uuids]);
			}
			if (!empty($emails)) {
				foreach ($emails as $email) {
					$accounts->orWhere(['like', 'email', $email, false]);
				}
			}
			if (!empty($telegrams)) {
				$accounts->orWhere(['telegram' => $telegrams]);
			}
			if (isset($pattern)) {
				$accounts->orWhere(['like', 'account_id', $pattern, false]);
			}
			if (empty($accounts->where)) {
				$accounts = [];
			} else {
				$accounts = $accounts->all();
			}
		} else {
			$accounts = [];
		}

		if (!Yii::$app->request->isAjax) {
			$accountsCount = count($accounts);
			$invoicesCount = count($invoices);
			$streamsCount = count($streams);

			/* Only one result, jump to it */
			if ($accountsCount + $invoicesCount + $streamsCount === 1) {
				if (isset($accounts[0])) {
					return $this->controller->redirect(['account/update', 'id' => $accounts[0]->account_id]);
				}
				if (isset($invoices[0])) {
					return $this->controller->redirect(['invoice/invoice', 'id' => $invoices[0]->invoice_id]);
				}
				if (isset($streams[0])) {
					return $this->controller->redirect(['stream/update', 'id' => $streams[0]->stream_id]);
				}
			}

			return $this->controller->render('search', compact('id'));
		}

		$data = [];

		foreach ($accounts as $account) {
			if (!isset($account->expires)) {
				$icon = '<i class="fas fa-exclamation-circle"></i>';
				$text = Html::encode(Yii::t('app', 'Unlimited'));
				$class = 'text-primary';
			} elseif ($account->isExpired()) {
				$icon = '<i class="fas fa-times-circle"></i>';
				$text = Html::encode(Yii::t('app', 'Expired'));
				$class = 'text-danger';
			} else {
				$icon = '<i class="fas fa-check-circle"></i>';
				$text = Html::encode(Yii::t('app', 'Expires') . ' ' . Yii::$app->formatter->asDate($account->expires));
				$class = 'text-success';
			}
			$status = Html::tag('span', "{$icon} {$text}", [
				'class' => "font-weight-bold text-nowrap text-uppercase {$class}",
			]);
			$data[] = [
				'item' => Html::tree([[Html::class, 'a'], [
					['div', Html::encode(Yii::t('app', 'Account')), [
						'class' => 'col-sm-3 font-weight-bold text-warning',
					]],
					['div', [
						['div', Html::encode($account->email), [
							'class' => 'font-weight-bold',
						]],
						['div', Html::encode($account->account_id), [
							'class' => 'text-xs text-monospace text-light',
						]],
					], [
						'class' => 'col-sm-6',
					]],
					['div', $status, [
						'class' => 'col-sm-3 text-sm-right',
					]],
				], ['account/update', 'id' => $account->account_id], [
					'class' => 'row px-4 py-2',
				]]),
			];
		}

		foreach ($invoices as $invoice) {
			$data[] = [
				'item' => Html::tree([[Html::class, 'a'], [
					['div', [
						['div', Html::encode(Yii::t('app', 'Invoice')), [
							'class' => 'font-weight-bold text-success',
						]],
						['div', Html::encode($invoice->account->email), [
							'class' => 'text-xs text-light',
						]],
					], [
						'class' => 'col-sm-3',
					]],
					['div', [
						['div', Html::encode(Yii::$app->formatter->asDate($invoice->created_at)), [
							'class' => 'font-weight-bold',
						]],
						['div', Html::encode($invoice->invoice_id), [
							'class' => 'text-xs text-monospace text-light',
						]],
					], [
						'class' => 'col-sm-6',
					]],
					['div', InvoiceStatus::widget(['invoice' => $invoice]), [
						'class' => 'col-sm-3 text-sm-right',
					]],
				], ['invoice/invoice', 'id' => $invoice->invoice_id], [
					'class' => 'row px-4 py-2',
				]]),
			];
		}

		foreach ($streams as $stream) {
			$data[] = [
				'item' => Html::tree([[Html::class, 'a'], [
					['div', [
						['div', Html::encode(Yii::t('app', 'Stream')), [
							'class' => 'font-weight-bold text-primary',
						]],
						['div', Html::encode($stream->account->email), [
							'class' => 'text-xs text-light',
						]],
					], [
						'class' => 'col-sm-3',
					]],
					['div', [
						['div', Html::encode($stream->name), [
							'class' => 'font-weight-bold',
						]],
						['div', Html::encode($stream->stream_id), [
							'class' => 'text-xs text-monospace text-light',
						]],
					], [
						'class' => 'col-sm-6',
					]],
					['div', ['span', [
						'Filter' => '<i class="fas fa-check-circle"></i>',
						'Review' => '<i class="fas fa-question-circle"></i>',
						'Money' => '<i class="fas fa-exclamation-circle"></i>',
						'White' => '<i class="fas fa-times-circle"></i>',
					][$stream->mode] . ' ' . Html::encode(Yii::t('app', $stream->mode)), [
						'class' => 'font-weight-bold text-uppercase ' . [
							'Filter' => 'text-success',
							'Review' => 'text-primary',
							'Money' => 'text-warning',
							'White' => 'text-danger',
						][$stream->mode],
					]], [
						'class' => 'col-sm-3 text-sm-right',
					]],
				], ['stream/update', 'id' => $stream->stream_id], [
					'class' => 'row px-4 py-2',
				]]),
			];
		}

		Yii::$app->response->format = Response::FORMAT_JSON;
		return compact('data');
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
