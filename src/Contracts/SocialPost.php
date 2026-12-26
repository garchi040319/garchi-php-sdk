<?php

namespace GarchiCMS\Contracts;

/**
 * A social post.
 */
class SocialPost {
    public string $id;
    /** draft, pending_approval, approved, scheduled, publishing, published, failed or cancelled. */
    public string $status;
    /** Whether a person approved the post as it is now. */
    public bool $is_approved;
    public ?string $body;
    public ?string $source_type;
    public ?string $source_id;
    /** @var array<int, array{id: string, name: string|null, delivery_status: string, url: string|null}> */
    public array $channels;
    /** @var array<int, array{source: string, id: string, alt_text: string|null}> */
    public array $media;
    public ?string $approved_at;
    public ?string $scheduled_at;
    public ?string $published_at;
    public ?string $created_at;
    public ?string $updated_at;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->id = (string) ($data['id'] ?? '');
        $this->status = (string) ($data['status'] ?? '');
        $this->is_approved = (bool) ($data['is_approved'] ?? false);
        $this->body = isset($data['body']) ? (string) $data['body'] : null;
        $this->source_type = isset($data['source_type']) ? (string) $data['source_type'] : null;
        $this->source_id = isset($data['source_id']) ? (string) $data['source_id'] : null;
        $this->channels = $data['channels'] ?? [];
        $this->media = $data['media'] ?? [];
        $this->approved_at = isset($data['approved_at']) ? (string) $data['approved_at'] : null;
        $this->scheduled_at = isset($data['scheduled_at']) ? (string) $data['scheduled_at'] : null;
        $this->published_at = isset($data['published_at']) ? (string) $data['published_at'] : null;
        $this->created_at = isset($data['created_at']) ? (string) $data['created_at'] : null;
        $this->updated_at = isset($data['updated_at']) ? (string) $data['updated_at'] : null;
    }
}
