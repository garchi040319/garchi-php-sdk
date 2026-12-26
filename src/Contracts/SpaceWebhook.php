<?php

namespace GarchiCMS\Contracts;

/**
 * A webhook of a space.
 */
class SpaceWebhook {
    public int $id;
    /** pages, items, assets, space or social. */
    public string $entity;
    public ?string $host;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->id = (int) ($data['id'] ?? 0);
        $this->entity = (string) ($data['entity'] ?? '');
        $this->host = isset($data['host']) ? (string) $data['host'] : null;
    }
}
