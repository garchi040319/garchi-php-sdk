<?php

namespace GarchiCMS\Contracts;

/**
 * A connected social channel.
 */
class SocialChannel {
    public string $id;
    public string $provider;
    public string $provider_name;
    public string $name;
    public ?string $type;
    /** active, needs_reconnect or revoked. */
    public string $status;
    public bool $can_publish;
    public ?string $status_reason;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->id = (string) ($data['id'] ?? '');
        $this->provider = (string) ($data['provider'] ?? '');
        $this->provider_name = (string) ($data['provider_name'] ?? '');
        $this->name = (string) ($data['name'] ?? '');
        $this->type = isset($data['type']) ? (string) $data['type'] : null;
        $this->status = (string) ($data['status'] ?? '');
        $this->can_publish = (bool) ($data['can_publish'] ?? false);
        $this->status_reason = isset($data['status_reason']) ? (string) $data['status_reason'] : null;
    }
}
