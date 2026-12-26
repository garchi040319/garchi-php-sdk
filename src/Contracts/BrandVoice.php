<?php

namespace GarchiCMS\Contracts;

/**
 * How the content of a space should sound.
 */
class BrandVoice {
    public ?string $guide;
    /** @var array<string, string|string[]> */
    public array $answers;
    public ?string $updated_at;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->guide = isset($data['guide']) ? (string) $data['guide'] : null;
        $this->answers = $data['answers'] ?? [];
        $this->updated_at = isset($data['updated_at']) ? (string) $data['updated_at'] : null;
    }
}
