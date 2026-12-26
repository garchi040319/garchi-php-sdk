<?php

namespace GarchiCMS\Contracts;

/**
 * A section of a page as it is being edited.
 */
class ManagedSection {
    public string $id;
    public ?string $name;
    public string $section_template_id;
    public ?string $parent_id;
    /** The place among the sections next to it, starting at 0. */
    public int $position;
    /** @var ManagedSectionField[] Every field of the section, including the empty ones. */
    public array $fields;
    /** @var ManagedSection[] The sections inside. Only with getPageForEditing(). */
    public array $children;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->id = (string) ($data['id'] ?? '');
        $this->name = isset($data['name']) ? (string) $data['name'] : null;
        $this->section_template_id = (string) ($data['section_template_id'] ?? '');
        $this->parent_id = isset($data['parent_id']) ? (string) $data['parent_id'] : null;
        $this->position = (int) ($data['position'] ?? 0);
        $this->fields = array_map(fn(array $entry) => new ManagedSectionField($entry), $data['fields'] ?? []);
        $this->children = array_map(fn(array $entry) => new ManagedSection($entry), $data['children'] ?? []);
    }
}
