<?php

namespace GarchiCMS\Contracts;

/**
 * A page as it is being edited, for managing the content of a space.
 */
class ManagedPage {
    public string $id;
    public string $title;
    public string $path;
    public ?string $description;
    public ?string $json_ld;
    public ?string $agent_description;
    public ?string $image;
    /** Whether the live site serves the page. */
    public bool $is_live;
    /** Whether a live page has changes that are not published yet. */
    public bool $has_unpublished_changes;
    /** The path the page is live at, which differs from $path while a new one waits to be published. */
    public ?string $live_path;
    /** The language of the values. Only with getPageForEditing(). */
    public ?string $language_id;
    /** @var ManagedSection[] Only with getPageForEditing(). */
    public array $sections;
    public ?string $created_at;
    public ?string $updated_at;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->id = (string) ($data['id'] ?? '');
        $this->title = (string) ($data['title'] ?? '');
        $this->path = (string) ($data['path'] ?? '');
        $this->description = isset($data['description']) ? (string) $data['description'] : null;
        $this->json_ld = isset($data['json_ld']) ? (string) $data['json_ld'] : null;
        $this->agent_description = isset($data['agent_description']) ? (string) $data['agent_description'] : null;
        $this->image = isset($data['image']) ? (string) $data['image'] : null;
        $this->is_live = (bool) ($data['is_live'] ?? false);
        $this->has_unpublished_changes = (bool) ($data['has_unpublished_changes'] ?? false);
        $this->live_path = isset($data['live_path']) ? (string) $data['live_path'] : null;
        $this->language_id = isset($data['language_id']) ? (string) $data['language_id'] : null;
        $this->sections = array_map(fn(array $entry) => new ManagedSection($entry), $data['sections'] ?? []);
        $this->created_at = isset($data['created_at']) ? (string) $data['created_at'] : null;
        $this->updated_at = isset($data['updated_at']) ? (string) $data['updated_at'] : null;
    }
}
