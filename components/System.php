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
use yii\base\Component;
use yii\base\UserException;

class System extends Component
{
	public function command(...$command)
	{
		return new class($command)
		{
			private $command;
			private $descriptors = [
				0 => ['pipe', 'r'],
			];
			private $input = '';
			private $cwd;

			public function __construct(array $command)
			{
				$this->command = $command;
				$this->cwd = Yii::getAlias('@app');
			}

			public function setWorkingDirectory(string $cwd): self
			{
				$this->cwd = $cwd;
				return $this;
			}

			public function writeInput(string $input): self
			{
				$this->input .= $input;
				return $this;
			}

			public function readOutput(): self
			{
				$this->descriptors[1] = ['pipe', 'w'];
				return $this;
			}

			public function execute(int &$exitCode = null): ?string
			{
				$process = proc_open($this->command, $this->descriptors, $pipes, $this->cwd);
				if (!is_resource($process)) {
					Yii::error('proc_open failed');
					throw new UserException('Server-side error');
				}
				if (isset($pipes[0])) {
					if (fwrite($pipes[0], $this->input) === false) {
						Yii::error('fwrite failed');
						throw new UserException('Server-side error');
					}
					fclose($pipes[0]);
				}
				if (isset($pipes[1])) {
					$output = stream_get_contents($pipes[1]);
					if (!is_string($output)) {
						Yii::error('stream_get_contents failed');
						throw new UserException('Server-side error');
					}
					fclose($pipes[1]);
				}
				$exitCode = proc_close($process);
				if ($exitCode !== 0) {
					Yii::error('proc_close returned non-zero exit code');
					throw new UserException('Server-side error');
				}
				return $output ?? null;
			}
		};
	}
}

/*
 * vim: ts=4 sw=4 noet
 */
