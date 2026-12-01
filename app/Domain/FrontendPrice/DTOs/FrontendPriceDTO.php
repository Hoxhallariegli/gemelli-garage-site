<?php

namespace App\Domain\FrontendPrice\DTOs;

class FrontendPriceDTO
{
    public function __construct(
        public readonly mixed $name,
        public readonly mixed $min_price,
        public readonly mixed $max_price,
        public readonly mixed $body_type_ids = [],
        public readonly mixed $active = true,
        public readonly mixed $notes = null,
    ) {}

    public static function fromArray(array $data): self {
        return new self(
            name: $data['name'] ?? null,
            min_price: $data['min_price'] ?? null,
            max_price: $data['max_price'] ?? null,
            body_type_ids: $data['body_type_ids'] ?? [],
            active: isset($data['active']) ? (bool)$data['active'] : true,
            notes: $data['notes'] ?? null,
        );
    }

    public function toArray(): array {
        return [
            'name' => $this->name,
            'min_price' => $this->min_price,
            'max_price' => $this->max_price,
            'body_type_ids' => $this->body_type_ids,
            'active' => $this->active,
            'notes' => $this->notes,
        ];
    }
}
