<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\customcontent;

use pocketmine\block\Block;
use pocketmine\block\BlockIdentifier;
use pocketmine\block\BlockTypeInfo;

/**
 * Block type created by the custom content API.
 *
 * The block is stateless in v1 (one network state), configurable light emission and break info come from the
 * definition. Its item form is the usual {@link \pocketmine\item\ItemBlock} generated from the block.
 */
class CustomBlock extends Block{
	public function __construct(
		BlockIdentifier $idInfo,
		string $name,
		BlockTypeInfo $typeInfo,
		private readonly int $lightLevel = 0
	){
		parent::__construct($idInfo, $name, $typeInfo);
	}

	public function getLightLevel() : int{
		return $this->lightLevel;
	}
}
