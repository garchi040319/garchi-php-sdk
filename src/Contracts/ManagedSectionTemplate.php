<?php

namespace GarchiCMS\Contracts;

/**
 * A section template with its fields.
 */
class ManagedSectionTemplate {
    public string $id;
    public string $name;
    public ?string $description;
    public ?string $agent_description;
    /** @var array<int, array{id: string, key: string, type: string, allowed_values: string|null, show_as: string|null}> */
    public array $props;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->id = (string) ($data['id'] ?? '');
        $this->name = (string) ($data['name'] ?? '');
        $this->description = isset($data['description']) ? (string) $data['description'] : null;
        $this->agent_description = isset($data['agent_description']) ? (string) $data['agent_description'] : null;
        $this->props = $data['props'] ?? [];
    }
}
