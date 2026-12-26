<?php

namespace GarchiCMS\Contracts;

/**
 * A file in the media library of a space.
 */
class ManagedAsset {
    public string $id;
    public ?string $name;
    public string $path;
    /** The size in words, such as "12.40kB". */
    public string $size;
    public string $type;
    public ?string $agent_description;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->id = (string) ($data['id'] ?? '');
        $this->name = isset($data['name']) ? (string) $data['name'] : null;
        $this->path = (string) ($data['path'] ?? '');
        $this->size = (string) ($data['size'] ?? '');
        $this->type = (string) ($data['type'] ?? '');
        $this->agent_description = isset($data['agent_description']) ? (string) $data['agent_description'] : null;
    }
}
