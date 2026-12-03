<?php

/*
 * This file is part of TodiumX, licensed under the GNU Lesser General Public License v3.
 */

declare(strict_types=1);

namespace pocketmine\customcontent;

use pocketmine\item\Item;
use pocketmine\item\ItemIdentifier;

/**
 * Item type created by the custom content API.
 *
 * A dedicated class is needed because the maximum stack size is configurable per definition, and the item has no
 * vanilla string ID: it is identified by the server-assigned identifier registered by {@link CustomItemManager}.
 */
final class CustomItem extends Item{
	public function __construct(
		ItemIdentifier $identifier,
		string $name,
		private readonly int $maxStackSize = 64
	){
		parent::__construct($identifier, $name);
	}

	public function getMaxStackSize() : int{
		return $this->maxStackSize;
	}
}
