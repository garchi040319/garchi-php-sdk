<?php

namespace GarchiCMS\Contracts;

/**
 * Represents an Attribute of a GarchiCMS Item.
 */
class GarchiAttribute {
    public int $id;
    public string $name;
    /** How many of the options have to be chosen. */
    public ?string $min;
    /** @var array<int, array{id: int, sku: string|null, name: string, price: float|null}> */
    public array $options;
    public string $key;
    public string $value;
    public ?string $type;

    public function __construct(array $data) {
        $this->id = $data['id'] ?? 0;
        $this->name = $data['name'] ?? '';
        $this->min = $data['min'] ?? null;
        $this->options = $data['options'] ?? [];
        $this->key = $data['key'] ?? '';
        $this->value = $data['value'] ?? '';
        $this->type = $data['type'] ?? '';
    }
}
