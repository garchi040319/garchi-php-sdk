<?php

namespace GarchiCMS\Contracts;

/**
 * A field of an item type.
 */
class ItemTypeField {
    /** The meta key the value of this field is stored under on an item. */
    public string $key;
    public string $label;
    public string $kind;
    public bool $required;
    public ?string $help_text;
    /** The meta type the value is stored as. */
    public string $meta_type;
    /** @var string[]|null The choices of a choice field. */
    public ?array $choices;
    /** @var array<int, array{key: string, label: string, kind: string}>|null The fields inside a group field. */
    public ?array $group_fields;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->key = (string) ($data['key'] ?? '');
        $this->label = (string) ($data['label'] ?? '');
        $this->kind = (string) ($data['kind'] ?? '');
        $this->required = (bool) ($data['required'] ?? false);
        $this->help_text = isset($data['help_text']) ? (string) $data['help_text'] : null;
        $this->meta_type = (string) ($data['meta_type'] ?? '');
        $this->choices = $data['choices'] ?? null;
        $this->group_fields = $data['group_fields'] ?? null;
    }
}
