<?php

namespace GarchiCMS\Contracts;

/**
 * Something scheduled, published or updated.
 */
class CalendarEvent {
    public string $id;
    /** social, data_item or page. */
    public string $source;
    /** scheduled, planned, published, failed or updated. */
    public string $kind;
    public string $title;
    public string $status;
    public string $at;
    /** True for a time without a time zone, exactly as it was entered. */
    public bool $floating;
    /** @var string[] */
    public array $channels;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->id = (string) ($data['id'] ?? '');
        $this->source = (string) ($data['source'] ?? '');
        $this->kind = (string) ($data['kind'] ?? '');
        $this->title = (string) ($data['title'] ?? '');
        $this->status = (string) ($data['status'] ?? '');
        $this->at = (string) ($data['at'] ?? '');
        $this->floating = (bool) ($data['floating'] ?? false);
        $this->channels = $data['channels'] ?? [];
    }
}
