<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\behaviorpacks\script\api;

/**
 * Thrown by script API handlers; the message is surfaced to the script as a JS Error.
 */
class ScriptApiException extends \RuntimeException{

}
