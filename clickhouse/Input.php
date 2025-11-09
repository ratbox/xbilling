<?php declare(strict_types = 1);
/*
 *  This file is part of XBilling payments software.
 *  Copyright (C) 2019-2025 XBilling.  All rights reserved.
 *
 *  THIS IS UNPUBLISHED PROPRIETARY SOURCE CODE OF ADSPECT.
 *  The copyright notice above does not evidence any
 *  actual or intended publication of such source code.
 */

namespace app\clickhouse;

use kak\clickhouse\Expression;
use kak\clickhouse\Schema;

class Input extends Expression
{
	public function __construct(Schema $schema, array $columns)
	{
		$structure = self::buildStructure($schema, $columns);
		parent::__construct("input('$structure')");
	}

	public static function buildStructure(Schema $schema, array $columns): string
	{
		$structure = [];
		foreach ($columns as $column => $type) {
			$column = $schema->quoteColumnName($column);
			$structure[] = "$column $type";
		}
		return implode(', ', $structure);
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
