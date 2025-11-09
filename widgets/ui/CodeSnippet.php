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

use Yii;
use yii\base\InvalidConfigException;
use yii\base\Widget;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

class CodeSnippet extends Widget
{
	public $lines;
	public $options = null;

	public function init(): void
	{
		parent::init();
		if (empty($this->lines) && !ArrayHelper::isIndexed($this->lines)) {
			throw new InvalidConfigException('The "lines" property must be a non-empty indexed array.');
		}
		if (isset($this->options) && !ArrayHelper::isAssociative($this->options)) {
			throw new InvalidConfigException('The "options" property must be an associative array.');
		}
	}

	public function run(): string
	{
		$css = <<<'css'
			.snippet {
				border-left: 3px solid rgba(0,0,0,.125);
				cursor: pointer;
				list-style-position: inside;
			}
			.snippet:hover {
				color: #ddd !important;
			}
			.snippet code {
				background: #ff9;
			}
			.snippet code:empty::after {
				content: "<\2026>";
			}
			.snippet * {
				font-family: "IBM Plex Mono", monospace !important;
				font-size: inherit !important;
			}
css;
		$this->view->registerCss($css, [], 'CodeSnippet');
		$options = [
			'encode' => false,
			'itemOptions' => [
				'class' => 'text-truncate',
			],
			'class' => ['snippet', 'my-3', 'pl-3', 'text-light'],
			'data' => [
				'copy' => '',  // see assets/js/main.js
				'toast' => Yii::t('widgets', 'Copied to clipboard.'),
			],
		];
		if (isset($this->options)) {
			$options = ArrayHelper::merge($options, $this->options);
		}
		return Html::ol($this->lines, $options);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
