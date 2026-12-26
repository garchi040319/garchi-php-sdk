<?php

namespace GarchiCMS\Contracts;

/**
 * An item in a list, published or not.
 */
class ManagedItemSummary {
    public int $item_id;
    public string $name;
    public ?string $slug;
    public ?string $sku;
    public ?int $parent_id;
    public bool $is_live;
    public bool $has_unpublished_changes;
    public ?string $scheduled_for_datetime;
    public ?string $updated_at;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->item_id = (int) ($data['item_id'] ?? 0);
        $this->name = (string) ($data['name'] ?? '');
        $this->slug = isset($data['slug']) ? (string) $data['slug'] : null;
        $this->sku = isset($data['sku']) ? (string) $data['sku'] : null;
        $this->parent_id = isset($data['parent_id']) ? (int) $data['parent_id'] : null;
        $this->is_live = (bool) ($data['is_live'] ?? false);
        $this->has_unpublished_changes = (bool) ($data['has_unpublished_changes'] ?? false);
        $this->scheduled_for_datetime = isset($data['scheduled_for_datetime']) ? (string) $data['scheduled_for_datetime'] : null;
        $this->updated_at = isset($data['updated_at']) ? (string) $data['updated_at'] : null;
    }
}
