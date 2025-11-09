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

use yii\bootstrap4\Accordion as YiiAccordion;

class Accordion extends YiiAccordion
{
	public function run()
	{
		$css = <<<'css'
			.accordion [data-toggle="collapse"]::before {
				margin-right: 0.5rem;
			}
			.accordion [data-toggle="collapse"][aria-expanded="false"]::before {
				content: "+";
			}
			.accordion [data-toggle="collapse"][aria-expanded="true"]::before {
				content: "\2212";
			}
css;
		$this->view->registerCss($css, [], 'Accordion');
		return parent::run();
	}

	public function renderItem($header, $item, $index)
	{
		/*
		 * The upstream version of Accordion has an annoying flaw
		 * that prevents us to collapse all of the items initially.
		 * This wrapper class exists solely to fix this issue.
		 */
		unset($item['expand']);
		return parent::renderItem($header, $item, $index);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
