<?php

namespace GarchiCMS\Contracts;

/**
 * The connected channels of a space, and how many publishes its plan has left.
 */
class SocialChannelList {
    /** @var SocialChannel[] */
    public array $data;
    public PublishingAllowance $publishing_allowance;

    /**
     * @param array<string, mixed> $data API response data.
     */
    public function __construct(array $data) {
        $this->data = array_map(fn(array $entry) => new SocialChannel($entry), $data['data'] ?? []);
        $this->publishing_allowance = new PublishingAllowance($data['publishing_allowance'] ?? []);
    }
}
