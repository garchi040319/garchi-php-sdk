<?php

namespace GarchiCMS\Contracts;

/**
 * The latest check of each source, and the runs left this month.
 */
class ContentCheckList {
    /** @var ContentCheck[] */
    public array $data;
    /** @var array{used: int, limit: int|null, resets_on: string} */
    public array $allowance;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->data = array_map(fn(array $entry) => new ContentCheck($entry), $data['data'] ?? []);
        $this->allowance = $data['allowance'] ?? [];
    }
}
