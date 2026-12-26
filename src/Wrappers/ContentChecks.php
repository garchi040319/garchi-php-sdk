<?php

namespace GarchiCMS\Wrappers;

use GarchiCMS\APIClient;
use GarchiCMS\Contracts\ContentCheck;
use GarchiCMS\Contracts\ContentCheckList;
use GarchiCMS\Exceptions\GarchiAPIException;

/**
 * Checks that compare a web page or a file with the content of a space, and show
 * where they disagree. On the Basic plan and above.
 */
class ContentChecks {
    protected APIClient $client;

    public function __construct(APIClient $client) {
        $this->client = $client;
    }

    /**
     * The latest check of each source, and how many runs are left this month.
     *
     * @param array{space_uid: string, asset_id?: string} $params
     * @return ContentCheckList
     * @throws GarchiAPIException
     */
    public function list(array $params): ContentCheckList {
        $response = $this->client->send('GET', [$params['space_uid'], 'content_checks'], APIClient::queryWithout($params, 'space_uid'));

        return new ContentCheckList($response);
    }

    /**
     * Start a check of a public https url or of an asset. It runs in the background:
     * get() it until its status is no longer pending.
     *
     * @param array{space_uid: string, url?: string, asset_id?: string} $params
     * @return ContentCheck
     * @throws GarchiAPIException
     */
    public function run(array $params): ContentCheck {
        $response = $this->client->send('POST', [$params['space_uid'], 'content_checks'], APIClient::jsonWithout($params, 'space_uid'));

        return new ContentCheck($response['data']);
    }

    /**
     * A check with every difference it found.
     *
     * @param array{space_uid: string, check_id: string} $params
     * @return ContentCheck
     * @throws GarchiAPIException
     */
    public function get(array $params): ContentCheck {
        $response = $this->client->send('GET', [$params['space_uid'], 'content_checks', $params['check_id']]);

        return new ContentCheck($response['data']);
    }

    /**
     * Ignore or restore differences by id, or save the checked web page as an asset.
     * Changes no page or item.
     *
     * @param array{space_uid: string, check_id: string, ignore?: string[], restore?: string[], save_page?: bool} $params
     * @return ContentCheck
     * @throws GarchiAPIException
     */
    public function update(array $params): ContentCheck {
        $response = $this->client->send('POST', [$params['space_uid'], 'content_checks', $params['check_id'], 'update'], APIClient::jsonWithout($params, 'space_uid', 'check_id'));

        return new ContentCheck($response['data']);
    }
}
