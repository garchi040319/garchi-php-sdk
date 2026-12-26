<?php

namespace GarchiCMS\Contracts;

/**
 * The blueprint for one kind of item, such as a product.
 */
class ItemType {
    public int $id;
    public string $name;
    public string $slug;
    public ?string $description;
    public ?string $icon;
    public int $items_count;
    /** @var ItemTypeField[] */
    public array $fields;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->id = (int) ($data['id'] ?? 0);
        $this->name = (string) ($data['name'] ?? '');
        $this->slug = (string) ($data['slug'] ?? '');
        $this->description = isset($data['description']) ? (string) $data['description'] : null;
        $this->icon = isset($data['icon']) ? (string) $data['icon'] : null;
        $this->items_count = (int) ($data['items_count'] ?? 0);
        $this->fields = array_map(fn(array $entry) => new ItemTypeField($entry), $data['fields'] ?? []);
    }
}
