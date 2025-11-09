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

use kak\clickhouse\Command as ClickhouseCommand;
use yii\helpers\ArrayHelper;
use yii\httpclient\Response;

class Command extends ClickhouseCommand
{
	public function getSql(): string
	{
		$sql = parent::getSql();
		$format = $this->getFormat();
		if ($format !== null && strpos($sql, ' FORMAT ') === false) {
			$sql .= ' FORMAT ' . $format;
		}
		return $sql;
	}

	/*
	 * This function adds support for:
	 * https://clickhouse.com/docs/engines/table-engines/special/external-data
	 * https://clickhouse.com/docs/sql-reference/table-functions/input
	 */
	public function executeWithData($data, array $params = []): Response
	{
		$db = $this->db;
		$params = ArrayHelper::merge($params, [
			'database' => $db->database,
			'query' => $this->getRawSql(),
		]);
		$transport = $db->transport;
		$url = $db->buildUrl($transport->baseUrl, $params);
		$request = $transport->createRequest()
			->setFullUrl($url)
			->setMethod('POST');
		if (is_array($data)) {
			foreach ($data as $name => $content) {
				$request->addFileContent($name, $content);
			}
		} else {
			$request->setContent($data);
		}
		$response = $request->send();
		$this->checkResponseStatus($response);
		return $response;
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
