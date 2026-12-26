<?php

namespace GarchiCMS\Contracts;

/**
 * An item as it is being edited, with its unpublished changes.
 */
class ManagedItem {
    public int $item_id;
    public string $name;
    public ?string $slug;
    public ?string $sku;
    public ?string $one_liner;
    public ?string $detail_description;
    public ?string $agent_description;
    public ?string $external_url;
    public ?float $price;
    public ?float $scratched_price;
    public ?int $stock;
    /** @var array<int, array{id: int, name: string}> */
    public array $categories;
    public ?int $item_type_id;
    public ?int $parent_id;
    /** @var array{asset_id: string|null, url: string}|null */
    public ?array $main_image;
    /** @var array<int, array{asset_id: string|null, url: string}> */
    public array $other_images;
    /** @var GarchiItemMeta[] A negative id belongs to an entry that gets its permanent id when the changes are published. */
    public array $meta;
    public bool $is_live;
    public bool $has_unpublished_changes;
    public ?string $scheduled_for_datetime;
    public ?string $created_at;
    public ?string $updated_at;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->item_id = (int) ($data['item_id'] ?? 0);
        $this->name = (string) ($data['name'] ?? '');
        $this->slug = isset($data['slug']) ? (string) $data['slug'] : null;
        $this->sku = isset($data['sku']) ? (string) $data['sku'] : null;
        $this->one_liner = isset($data['one_liner']) ? (string) $data['one_liner'] : null;
        $this->detail_description = isset($data['detail_description']) ? (string) $data['detail_description'] : null;
        $this->agent_description = isset($data['agent_description']) ? (string) $data['agent_description'] : null;
        $this->external_url = isset($data['external_url']) ? (string) $data['external_url'] : null;
        $this->price = isset($data['price']) ? (float) $data['price'] : null;
        $this->scratched_price = isset($data['scratched_price']) ? (float) $data['scratched_price'] : null;
        $this->stock = isset($data['stock']) ? (int) $data['stock'] : null;
        $this->categories = $data['categories'] ?? [];
        $this->item_type_id = isset($data['item_type_id']) ? (int) $data['item_type_id'] : null;
        $this->parent_id = isset($data['parent_id']) ? (int) $data['parent_id'] : null;
        $this->main_image = $data['main_image'] ?? null;
        $this->other_images = $data['other_images'] ?? [];
        $this->meta = array_map(fn(array $entry) => new GarchiItemMeta($entry), $data['meta'] ?? []);
        $this->is_live = (bool) ($data['is_live'] ?? false);
        $this->has_unpublished_changes = (bool) ($data['has_unpublished_changes'] ?? false);
        $this->scheduled_for_datetime = isset($data['scheduled_for_datetime']) ? (string) $data['scheduled_for_datetime'] : null;
        $this->created_at = isset($data['created_at']) ? (string) $data['created_at'] : null;
        $this->updated_at = isset($data['updated_at']) ? (string) $data['updated_at'] : null;
    }
}
