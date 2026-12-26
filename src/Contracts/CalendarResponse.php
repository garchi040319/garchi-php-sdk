<?php

namespace GarchiCMS\Contracts;

/**
 * The content calendar between two dates.
 */
class CalendarResponse {
    /** @var CalendarEvent[] */
    public array $data;
    /** True when there were more events than could be returned. */
    public bool $truncated;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->data = array_map(fn(array $entry) => new CalendarEvent($entry), $data['data'] ?? []);
        $this->truncated = (bool) ($data['truncated'] ?? false);
    }
}
