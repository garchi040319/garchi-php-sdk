<?php

namespace GarchiCMS\Contracts;

/**
 * A field of a section with its value.
 */
class ManagedSectionField {
    public string $id;
    public string $key;
    /** text, longtext, media, richtext, select, date, icon_hero or icon_lucid. */
    public string $type;
    /** The choices of a select, separated by commas. */
    public ?string $allowed_values;
    public ?string $show_as;
    /** The text, or the URL of a media field. Null when it is empty. */
    public ?string $value;
    public ?string $asset_id;
    /** The language of the value: the default one while the field has no translation. */
    public ?string $language_id;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->id = (string) ($data['id'] ?? '');
        $this->key = (string) ($data['key'] ?? '');
        $this->type = (string) ($data['type'] ?? '');
        $this->allowed_values = isset($data['allowed_values']) ? (string) $data['allowed_values'] : null;
        $this->show_as = isset($data['show_as']) ? (string) $data['show_as'] : null;
        $this->value = isset($data['value']) ? (string) $data['value'] : null;
        $this->asset_id = isset($data['asset_id']) ? (string) $data['asset_id'] : null;
        $this->language_id = isset($data['language_id']) ? (string) $data['language_id'] : null;
    }
}
