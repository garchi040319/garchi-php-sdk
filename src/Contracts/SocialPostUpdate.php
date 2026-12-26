<?php

namespace GarchiCMS\Contracts;

/**
 * The result of changing a social post.
 */
class SocialPostUpdate {
    public SocialPost $data;
    /** True when a person had approved the post and the change took the approval away. */
    public bool $approval_withdrawn;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->data = new SocialPost($data['data'] ?? []);
        $this->approval_withdrawn = (bool) ($data['approval_withdrawn'] ?? false);
    }
}
