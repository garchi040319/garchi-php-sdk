<?php

namespace GarchiCMS\Contracts;

/**
 * A language added to a space.
 */
class SpaceLanguage {
    public string $id;
    public string $name;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->id = (string) ($data['id'] ?? '');
        $this->name = (string) ($data['name'] ?? '');
    }
}
