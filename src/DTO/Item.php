<?php
declare(strict_types=1);

namespace RusWallet\Sdk\DTO;

use RusWallet\Sdk\Enums\ItemType;

final class Item implements \JsonSerializable
{
    public function __construct(
        public readonly string $title,
        public readonly float $price,
        public readonly int $quantity = 1,
        public readonly ?ItemType $type = null,
        public readonly ?string $brand = null,
        public readonly ?string $model = null,
        public readonly ?string $groupId = null,
        public readonly ?string $extId = null,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return array_filter([
            'title' => $this->title,
            'price' => $this->price,
            'quantity' => $this->quantity,
            'type' => $this->type?->value,
            'brand' => $this->brand,
            'model' => $this->model,
            'group_id' => $this->groupId,
            'ext_id' => $this->extId,
        ], static fn ($v) => $v !== null);
    }
}
