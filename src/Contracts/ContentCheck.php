<?php

namespace GarchiCMS\Contracts;

/**
 * A check that compares a web page or a file with the content of a space.
 */
class ContentCheck {
    public string $id;
    public string $source;
    public ?string $url;
    public ?string $asset_id;
    /** pending while it runs, then done or failed. */
    public string $status;
    public ?string $error;
    public ?string $summary;
    public ?string $relevance;
    public bool $source_changed_since;
    public int $open_differences;
    public bool $can_save_page;
    public ?string $saved_asset_id;
    public ?string $checked_at;
    /** @var ContentCheckDifference[] Only with get() and update(). */
    public array $differences;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->id = (string) ($data['id'] ?? '');
        $this->source = (string) ($data['source'] ?? '');
        $this->url = isset($data['url']) ? (string) $data['url'] : null;
        $this->asset_id = isset($data['asset_id']) ? (string) $data['asset_id'] : null;
        $this->status = (string) ($data['status'] ?? '');
        $this->error = isset($data['error']) ? (string) $data['error'] : null;
        $this->summary = isset($data['summary']) ? (string) $data['summary'] : null;
        $this->relevance = isset($data['relevance']) ? (string) $data['relevance'] : null;
        $this->source_changed_since = (bool) ($data['source_changed_since'] ?? false);
        $this->open_differences = (int) ($data['open_differences'] ?? 0);
        $this->can_save_page = (bool) ($data['can_save_page'] ?? false);
        $this->saved_asset_id = isset($data['saved_asset_id']) ? (string) $data['saved_asset_id'] : null;
        $this->checked_at = isset($data['checked_at']) ? (string) $data['checked_at'] : null;
        $this->differences = array_map(fn(array $entry) => new ContentCheckDifference($entry), $data['differences'] ?? []);
    }
}
