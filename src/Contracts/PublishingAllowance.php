<?php

namespace GarchiCMS\Contracts;

/**
 * The publishes the plan includes for a space. Writing posts is never limited.
 */
class PublishingAllowance {
    public int $used;
    /** Null when there is no limit. */
    public ?int $limit;
    public ?int $remaining;
    public bool $unlimited;
    public bool $can_publish;
    public ?string $resets_on;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->used = (int) ($data['used'] ?? 0);
        $this->limit = isset($data['limit']) ? (int) $data['limit'] : null;
        $this->remaining = isset($data['remaining']) ? (int) $data['remaining'] : null;
        $this->unlimited = (bool) ($data['unlimited'] ?? false);
        $this->can_publish = (bool) ($data['can_publish'] ?? false);
        $this->resets_on = isset($data['resets_on']) ? (string) $data['resets_on'] : null;
    }
}
