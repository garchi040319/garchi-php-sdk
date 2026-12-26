<?php

namespace GarchiCMS\Contracts;

/**
 * A place where a checked source and the space disagree.
 */
class ContentCheckDifference {
    public string $id;
    /** open, ignored, or text_changed when the text in the space was edited since. */
    public string $state;
    public string $topic;
    public string $explanation;
    public string $where;
    public string $field;
    public string $space_says;
    public string $source_says;
    public ?int $source_page;
    /** @var array{content_type: string, content_id: string, section_id: string|null, prop_id: string|null, language_id: string|null, meta_id: string|null, field: string|null}|null */
    public ?array $target;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->id = (string) ($data['id'] ?? '');
        $this->state = (string) ($data['state'] ?? '');
        $this->topic = (string) ($data['topic'] ?? '');
        $this->explanation = (string) ($data['explanation'] ?? '');
        $this->where = (string) ($data['where'] ?? '');
        $this->field = (string) ($data['field'] ?? '');
        $this->space_says = (string) ($data['space_says'] ?? '');
        $this->source_says = (string) ($data['source_says'] ?? '');
        $this->source_page = isset($data['source_page']) ? (int) $data['source_page'] : null;
        $this->target = $data['target'] ?? null;
    }
}
