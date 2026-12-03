<?php

/*
 * This file is part of BedrockProtocol.
 * Copyright (C) 2014-2022 PocketMine Team <https://github.com/pmmp/BedrockProtocol>
 *
 * BedrockProtocol is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Lesser General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 */

declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol\types\inventory;

use pmmp\encoding\Byte;
use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pmmp\encoding\VarInt;
use pocketmine\math\Vector3;
use pocketmine\network\mcpe\protocol\InventoryTransactionPacket;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\GetTypeIdFromConstTrait;

class ReleaseItemTransactionData extends TransactionData{
	use GetTypeIdFromConstTrait;

	public const ID = InventoryTransactionPacket::TYPE_RELEASE_ITEM;

	public const ACTION_RELEASE = 0; //bow shoot
	public const ACTION_CONSUME = 1; //eat food, drink potion

	private int $actionType;
	private int $hotbarSlot;
	private ItemStackWrapper $itemInHand;
	private Vector3 $headPosition;
	private int $hand = 0;

	public function getActionType() : int{
		return $this->actionType;
	}

	public function getHotbarSlot() : int{
		return $this->hotbarSlot;
	}

	public function getItemInHand() : ItemStackWrapper{
		return $this->itemInHand;
	}

	public function getHeadPosition() : Vector3{
		return $this->headPosition;
	}

	/**
	 * Hand used for this interaction: 0 = mainhand, 1 = offhand.
	 */
	public function getHand() : int{
		return $this->hand;
	}

	protected function decodeData(ByteBufferReader $in) : void{
		$this->actionType = VarInt::readSignedInt($in);
		$this->hotbarSlot = VarInt::readSignedInt($in);
		$this->itemInHand = CommonTypes::getNetworkItemStackDescriptor($in);
		$this->headPosition = CommonTypes::getVector3($in);
		$this->hand = Byte::readUnsigned($in);
	}

	protected function encodeData(ByteBufferWriter $out) : void{
		VarInt::writeSignedInt($out, $this->actionType);
		VarInt::writeSignedInt($out, $this->hotbarSlot);
		CommonTypes::putNetworkItemStackDescriptor($out, $this->itemInHand);
		CommonTypes::putVector3($out, $this->headPosition);
		Byte::writeUnsigned($out, $this->hand);
	}

	/**
	 * @generate-create-func
	 */
	private static function initSelf(int $actionType, int $hotbarSlot, ItemStackWrapper $itemInHand, Vector3 $headPosition, int $hand = 0) : self{
		$result = new self;
		$result->actionType = $actionType;
		$result->hotbarSlot = $hotbarSlot;
		$result->itemInHand = $itemInHand;
		$result->headPosition = $headPosition;
		$result->hand = $hand;
		return $result;
	}

	/**
	 * @param NetworkInventoryAction[] $actions
	 */
	public static function new(array $actions, int $actionType, int $hotbarSlot, ItemStackWrapper $itemInHand, Vector3 $headPosition) : self{
		$result = self::initSelf($actionType, $hotbarSlot, $itemInHand, $headPosition);
		$result->actions = $actions;
		return $result;
	}
}
