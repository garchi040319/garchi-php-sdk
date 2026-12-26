<?php

namespace GarchiCMS\Wrappers;

use GarchiCMS\APIClient;
use GarchiCMS\Contracts\PaginatedResponse;
use GarchiCMS\Contracts\SocialChannelList;
use GarchiCMS\Contracts\SocialPost;
use GarchiCMS\Contracts\SocialPostUpdate;
use GarchiCMS\Exceptions\GarchiAPIException;

/**
 * Social posts, as drafts and requests for approval. A person approves, schedules
 * and publishes them in the Garchi dashboard.
 */
class Social {
    protected APIClient $client;

    public function __construct(APIClient $client) {
        $this->client = $client;
    }

    /**
     * The connected channels of a space, and how many publishes its plan has left.
     *
     * @param string $space_uid
     * @return SocialChannelList
     * @throws GarchiAPIException
     */
    public function listChannels(string $space_uid): SocialChannelList {
        $response = $this->client->send('GET', [$space_uid, 'social', 'channels']);

        return new SocialChannelList($response);
    }

    /**
     * The posts of a space, newest first.
     *
     * @param array{space_uid: string, status?: string, size?: int, page?: int} $params
     * @return PaginatedResponse<SocialPost>
     * @throws GarchiAPIException
     */
    public function listPosts(array $params): PaginatedResponse {
        $response = $this->client->send('GET', [$params['space_uid'], 'social', 'posts'], APIClient::queryWithout($params, 'space_uid'));

        return new PaginatedResponse($response, SocialPost::class);
    }

    /**
     * One post.
     *
     * @param array{space_uid: string, post_id: string} $params
     * @return SocialPost
     * @throws GarchiAPIException
     */
    public function getPost(array $params): SocialPost {
        $response = $this->client->send('GET', [$params['space_uid'], 'social', 'posts', $params['post_id']]);

        return new SocialPost($response['data']);
    }

    /**
     * Create a post as a draft. Nothing is sent to a social network.
     *
     * @param array{space_uid: string, body: string, channel_ids: string[], media?: array<int, array{source: string, id: string|int, alt_text?: string|null}>, source_type?: string, source_id?: string|int} $params
     * @return SocialPost
     * @throws GarchiAPIException
     */
    public function createPost(array $params): SocialPost {
        $response = $this->client->send('POST', [$params['space_uid'], 'social', 'posts'], APIClient::jsonWithout($params, 'space_uid'));

        return new SocialPost($response['data']);
    }

    /**
     * Change a post that has not gone out yet. Changing an approved post withdraws its
     * approval. An empty media list removes the media.
     *
     * @param array{space_uid: string, post_id: string, body?: string, channel_ids?: string[], media?: array<int, array{source: string, id: string|int, alt_text?: string|null}>} $params
     * @return SocialPostUpdate
     * @throws GarchiAPIException
     */
    public function updatePost(array $params): SocialPostUpdate {
        $response = $this->client->send('POST', [$params['space_uid'], 'social', 'posts', $params['post_id'], 'update'], APIClient::jsonWithout($params, 'space_uid', 'post_id'));

        return new SocialPostUpdate($response);
    }

    /**
     * Mark a post as ready for a person to approve in the dashboard.
     *
     * @param array{space_uid: string, post_id: string} $params
     * @return SocialPost
     * @throws GarchiAPIException
     */
    public function requestApproval(array $params): SocialPost {
        $response = $this->client->send('POST', [$params['space_uid'], 'social', 'posts', $params['post_id'], 'request_approval']);

        return new SocialPost($response['data']);
    }
}
