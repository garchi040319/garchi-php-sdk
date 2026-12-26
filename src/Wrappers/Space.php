<?php

namespace GarchiCMS\Wrappers;

use GarchiCMS\APIClient;
use GarchiCMS\Contracts\BrandVoice;
use GarchiCMS\Contracts\CalendarResponse;
use GarchiCMS\Contracts\SpaceLanguage;
use GarchiCMS\Contracts\SpaceWebhook;
use GarchiCMS\Exceptions\GarchiAPIException;
use GarchiCMS\Contracts\GarchiCategory;
use GarchiCMS\Contracts\GarchiPage;
use GarchiCMS\Contracts\GarchiSpace;
use GarchiCMS\Contracts\PaginatedResponse;
use GuzzleHttp\Psr7\MultipartStream;

/**
 * Wrapper for Space API endpoints.
 */
class Space {
    protected APIClient $client;

    public function __construct(APIClient $client) {
        $this->client = $client;
    }

    /**
     * Get categories of a space.
     *
     * @param string $space_uid
     * @return GarchiCategory[]
     */
    public function categories(string $space_uid): array {
        $response = $this->client->request('GET', "/space/{$space_uid}/categories");

        if (isset($response['error'])) {
            throw new \Exception("API Error: " . $response['error']);
        }

        return array_map(fn($item) => new GarchiCategory($item), $response['data'] ?? []);
    }

    /**
     * Get all spaces with pagination.
     *
     * @param array $params PaginateQueryParams
     * @return PaginatedResponse<GarchiSpace>
     */
    public function getAll(array $params): PaginatedResponse {
        $response = $this->client->request('GET', "/spaces", ['query' => $params]);

        if (isset($response['error'])) {
            throw new \Exception("API Error: " . $response['error']);
        }

        return new PaginatedResponse($response, GarchiSpace::class);
    }

    /**
     * Get a specific space by UID.
     *
     * @param string $space_uid
     * @return GarchiSpace
     */
    public function get(string $space_uid): GarchiSpace {
        $response = $this->client->request('GET', "/space/{$space_uid}");

        if (isset($response['error'])) {
            throw new \Exception("API Error: " . $response['error']);
        }

        return new GarchiSpace($response['data']);
    }

    /**
     * Create a new space.
     *
     * @param array $params ['name' => string, 'logo' => string (file path)]
     * @return GarchiSpace
     */
    public function create(array $params): GarchiSpace {
        $multipart = [];
        $multipart[] = ['name' => 'name', 'contents' => $params['name']];

        if (!empty($params['logo'])) {
            $multipart[] = [
                'name'     => 'logo',
                'contents' => fopen($params['logo'], 'r'),
                'filename' => basename($params['logo'])
            ];
        }

        $response = $this->client->request('POST', "/space", ['multipart' => $multipart]);

        if (isset($response['error'])) {
            throw new \Exception("API Error: " . $response['error']);
        }

        return new GarchiSpace($response['data']);
    }

    /**
     * Update an existing space.
     *
     * @param string $space_uid
     * @param array $params ['name' => string, 'logo' => string (file path)]
     * @return string
     */
    public function update(string $space_uid, array $params): string {
        $multipart = [];

        if (!empty($params['name'])) {
            $multipart[] = ['name' => 'name', 'contents' => $params['name']];
        }

        if (!empty($params['logo'])) {
            $multipart[] = [
                'name'     => 'logo',
                'contents' => fopen($params['logo'], 'r'),
                'filename' => basename($params['logo'])
            ];
        }

        $response = $this->client->request('POST', "/update/space/{$space_uid}", ['multipart' => $multipart]);

        if (isset($response['error'])) {
            throw new \Exception("API Error: " . $response['error']);
        }

        return $response['data'];
    }

    /**
     * Delete a space.
     *
     * @param string $space_uid
     * @return string
     */
    public function delete(string $space_uid): string {
        $response = $this->client->request('POST', "/delete/space/{$space_uid}");

        if (isset($response['error'])) {
            throw new \Exception("API Error: " . $response['error']);
        }

        return $response['data'];
    }

    /**
     * List pages of a space.
     *
     * @param string $space_uid
     * @return GarchiPage[]
     */
    public function listPages(string $space_uid): array {
        $response = $this->client->request('GET', "/space/{$space_uid}/pages");

        if (isset($response['error'])) {
            throw new \Exception("API Error: " . $response['error']);
        }

        return array_map(fn($item) => new GarchiPage($item), $response);
    }

    /**
     * List section templates of a space.
     *
     * @param string $space_uid
     * @return array
     */
    public function listSectionTemplates(string $space_uid): array {
        $response = $this->client->request('GET', "/space/{$space_uid}/section_templates");

        if (isset($response['error'])) {
            throw new \Exception("API Error: " . $response['error']);
        }

        return $response;
    }

    /**
     * The languages added to a space, besides the default one.
     *
     * @param string $space_uid
     * @return SpaceLanguage[]
     * @throws GarchiAPIException
     */
    public function listLanguages(string $space_uid): array {
        $response = $this->client->send('GET', [$space_uid, 'languages']);

        return array_map(fn(array $entry) => new SpaceLanguage($entry), $response['data']);
    }

    /**
     * Add a language to a space, such as "fr". Returns all the languages of the space.
     *
     * @param array{space_uid: string, language_id: string} $params
     * @return SpaceLanguage[]
     * @throws GarchiAPIException
     */
    public function addLanguage(array $params): array {
        $response = $this->client->send('POST', [$params['space_uid'], 'languages'], APIClient::jsonWithout($params, 'space_uid'));

        return array_map(fn(array $entry) => new SpaceLanguage($entry), $response['data']);
    }

    /**
     * Have Garchi call a URL when this kind of content changes: pages, items, assets,
     * space or social. The webhook secret is shown only in the dashboard.
     *
     * @param array{space_uid: string, entity: string, url: string} $params
     * @return SpaceWebhook
     * @throws GarchiAPIException
     */
    public function addWebhook(array $params): SpaceWebhook {
        $response = $this->client->send('POST', [$params['space_uid'], 'webhooks'], APIClient::jsonWithout($params, 'space_uid'));

        return new SpaceWebhook($response['data']);
    }

    /**
     * How the content of a space should sound. Part of Garchi Pro.
     *
     * @param string $space_uid
     * @return BrandVoice
     * @throws GarchiAPIException
     */
    public function getBrandVoice(string $space_uid): BrandVoice {
        $response = $this->client->send('GET', [$space_uid, 'brand_voice']);

        return new BrandVoice($response['data']);
    }

    /**
     * Save the brand voice of a space. The guide and the answers each replace the
     * current ones; one left out stays. Part of Garchi Pro.
     *
     * @param array{space_uid: string, guide?: string|null, answers?: array<string, string|string[]>|null} $params
     * @return BrandVoice
     * @throws GarchiAPIException
     */
    public function updateBrandVoice(array $params): BrandVoice {
        $response = $this->client->send('POST', [$params['space_uid'], 'brand_voice'], APIClient::jsonWithout($params, 'space_uid'));

        return new BrandVoice($response['data']);
    }

    /**
     * What is scheduled, published and updated between two dates (Y-m-d), up to
     * 93 days apart. Part of Garchi Pro.
     *
     * @param array{space_uid: string, from: string, to: string, timezone?: string, sources?: string[], kinds?: string[]} $params
     * @return CalendarResponse
     * @throws GarchiAPIException
     */
    public function getCalendar(array $params): CalendarResponse {
        foreach (['sources', 'kinds'] as $list) {
            if (is_array($params[$list] ?? null)) {
                $params[$list] = implode(',', $params[$list]);
            }
        }

        $response = $this->client->send('GET', [$params['space_uid'], 'calendar'], APIClient::queryWithout($params, 'space_uid'));

        return new CalendarResponse($response);
    }
}
