<?php

/*
 *
 *  ____            _        _   __  __ _                  __  __ ____
 * |  _ \ ___   ___| | _____| |_|  \/  (_)_ __   ___      |  \/  |  _ \
 * | |_) / _ \ / __| |/ / _ \ __| |\/| | | '_ \ / _ \_____| |\/| | |_) |
 * |  __/ (_) | (__|   <  __/ |_| |  | | | | | |  __/_____| |  | |  __/
 * |_|   \___/ \___|_|\_\___|\__|_|  |_|_|_| |_|\___|     |_|  |_|_|
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * @author PocketMine Team
 * @link http://www.pocketmine.net/
 *
 *
 */

declare(strict_types=1);

namespace pocketmine\behaviorpacks;

use function array_filter;
use function array_values;
use function get_debug_type;
use function is_scalar;
use function str_starts_with;

/**
 * Logger that discards everything, used to keep test output clean.
 */
class TestLogger implements \Logger{
	/** @var string[] */
	public array $messages = [];

	public function emergency($message) : void{ $this->record("emergency", $message); }
	public function alert($message) : void{ $this->record("alert", $message); }
	public function critical($message) : void{ $this->record("critical", $message); }
	public function error($message) : void{ $this->record("error", $message); }
	public function warning($message) : void{ $this->record("warning", $message); }
	public function notice($message) : void{ $this->record("notice", $message); }
	public function info($message) : void{ $this->record("info", $message); }
	public function debug($message) : void{ $this->record("debug", $message); }
	public function log($level, $message) : void{ $this->record((string) $level, $message); }
	public function logException(\Throwable $e, $trace = null) : void{ $this->record("error", $e->getMessage()); }

	private function record(string $level, mixed $message) : void{
		$this->messages[] = "[$level] " . (is_scalar($message) ? (string) $message : get_debug_type($message));
	}

	/**
	 * @return string[]
	 */
	public function getMessages(string $level = "") : array{
		if($level === ""){
			return $this->messages;
		}
		return array_values(array_filter($this->messages, static fn(string $m) => str_starts_with($m, "[$level]")));
	}
}
