<?php

namespace GarchiCMS\Wrappers;

use GarchiCMS\APIClient;
use GarchiCMS\Contracts\ManagedItem;
use GarchiCMS\Contracts\ManagedItemSummary;
use GarchiCMS\Contracts\PaginatedResponse;
use GarchiCMS\Exceptions\GarchiAPIException;
use GarchiCMS\Contracts\GarchiItem;
use GarchiCMS\Contracts\GarchiItemMeta;
use GarchiCMS\Contracts\GarchiItemAPIResponse;

class DataItem {
    protected APIClient $client;

    public function __construct(APIClient $client) {
        $this->client = $client;
    }

    public function create(array $params): GarchiItem {
        $response = $this->client->requestOrFail('POST', "/item", ['json' => $params]);
        return new GarchiItem($response['data']);
    }

    public function delete(array $params): string {
        $response = $this->client->requestOrFail('POST', "/delete/item", ['json' => $params]);
        return $response['data'];
    }

    /**
     * Update a data item. For an item that is already published, the update
     * is kept as unpublished changes unless `make_public` is true. Use
     * updateWithStatus() to know which happened.
     */
    public function update(array $params): string {
        $response = $this->client->requestOrFail('POST', "/update/item", ['json' => $params]);
        return $response['data'];
    }

    /**
     * Update a data item and learn whether a published item's changes were
     * published or kept as unpublished changes.
     *
     * @return array{data?: string, has_draft?: bool, error?: string, status?: int, message?: string}
     *         `has_draft` is true when a published item's update was kept as
     *         unpublished changes, and false when it was published; it is
     *         absent for an item that is not published. On failure, `error`,
     *         `status` and the API's `message` (for example a 409 saying why
     *         the changes could not be published) are returned instead.
     */
    public function updateWithStatus(array $params): array {
        return $this->client->request('POST', "/update/item", ['json' => $params]);
    }

    public function createMetaInfo(array $params): array {
        $response = $this->client->requestOrFail('POST', "/item_meta", ['json' => $params]);
        return array_map(fn($item) => new GarchiItemMeta($item), $response['data']);
    }

    public function deleteMetaInfo(array $params): string {
        $response = $this->client->requestOrFail('POST', "/delete/item_meta", ['json' => $params]);
        return $response['data'];
    }

    public function updateMetaInfo(array $params): string {
        $response = $this->client->requestOrFail('POST', "/update/item_meta", ['json' => $params]);
        return $response['data'];
    }

    public function getBySpace(array $params): GarchiItemAPIResponse {
        $response = $this->client->requestOrFail('GET', "/space/{$params['uid']}/items", ['query' => $params]);
        return new GarchiItemAPIResponse($response);
    }

    public function semanticSearch(array $params): array {
        $response = $this->client->requestOrFail('GET', "/items/semantic-search", ['query' => $params]);
        return array_map(fn($item) => new GarchiItem($item), $response['data']);
    }

    public function featured(array $params): GarchiItemAPIResponse {
        $response = $this->client->requestOrFail('GET', "/items/featured", ['query' => $params]);
        return new GarchiItemAPIResponse($response);
    }

    public function get(array $params): GarchiItem {
        $response = $this->client->requestOrFail('GET', "/item/{$params['item']}", ['query' => $params]);
        return new GarchiItem($response['data'][0]);
    }

    public function getAll(array $params): GarchiItemAPIResponse {
        $response = $this->client->requestOrFail('GET', "/items", ['query' => $params]);
        return new GarchiItemAPIResponse($response);
    }

    public function filter(array $params): array {
        $response = $this->client->requestOrFail('POST', "/items/filter", [
            'json' => $params['body'],
            'query' => $params['query']
        ]);
        return array_map(fn($item) => new GarchiItem($item), $response['data']);
    }

    public function filterByMeta(array $params): array {
        $response = $this->client->requestOrFail('POST', "/items/filter/bymeta", [
            'json' => $params['body'],
            'query' => $params['query']
        ]);
        return array_map(fn($item) => new GarchiItem($item), $response['data']);
    }

    public function getByIds(array $params): GarchiItemAPIResponse {
        $response = $this->client->requestOrFail('POST', "/items/byids", [
            'json' => $params['body'],
            'query' => $params['query']
        ]);
        return new GarchiItemAPIResponse($response);
    }

    /**
     * Query the published items of a space with conditions on their fields and
     * metadata, including nested JSON values: ['uid' => ..., 'where' => ...,
     * 'sort' => [...], 'page' => 1, 'size' => 10, 'children' => 'include'].
     */
    public function query(array $params): GarchiItemAPIResponse {
        $uid = $params['uid'];
        unset($params['uid']);
        $response = $this->client->requestOrFail('POST', "/space/{$uid}/items/query", ['json' => (object) $params]);
        return new GarchiItemAPIResponse($response);
    }

    /**
     * The published items inside an item (variants of a product, lessons of a
     * course), in their order: ['uid' => ..., 'item' => id or slug, 'page' => 1,
     * 'size' => 10, 'children' => 'include'].
     */
    public function getChildren(array $params): GarchiItemAPIResponse {
        $uid = $params['uid'];
        $item = rawurlencode((string) $params['item']);
        unset($params['uid'], $params['item']);
        $response = $this->client->requestOrFail('GET', "/space/{$uid}/items/{$item}/children", ['query' => $params]);
        return new GarchiItemAPIResponse($response);
    }

    /**
     * Every item of a space, published or not, and whether it has unpublished changes.
     * The status is live or not_live.
     *
     * @param array{space_uid: string, search?: string, status?: string, size?: int, page?: int} $params
     * @return PaginatedResponse<ManagedItemSummary>
     * @throws GarchiAPIException
     */
    public function listWithStatus(array $params): PaginatedResponse {
        $response = $this->client->send('GET', [$params['space_uid'], 'items', 'status'], APIClient::queryWithout($params, 'space_uid'));

        return new PaginatedResponse($response, ManagedItemSummary::class);
    }

    /**
     * An item as it is being edited, with its unpublished changes, published or not.
     *
     * @param array{space_uid: string, item_id: int} $params
     * @return ManagedItem
     * @throws GarchiAPIException
     */
    public function getForEditing(array $params): ManagedItem {
        $response = $this->client->send('GET', [$params['space_uid'], 'items', $params['item_id'], 'draft']);

        return new ManagedItem($response['data']);
    }

    /**
     * Create an item that is not live until it is published with publish(), or by its
     * scheduled_for_datetime (UTC, as Y-m-d H:i).
     *
     * @param array{space_uid: string, name: string, categories: int[], one_liner?: string|null, detail_description?: string|null,
     *     agent_description?: string|null, slug?: string|null, sku?: string|null, stock?: int|null, price?: float|null,
     *     scratched_price?: float|null, external_url?: string|null, item_type_id?: int|null, parent_id?: int|null,
     *     scheduled_for_datetime?: string|null} $params
     * @return ManagedItem
     * @throws GarchiAPIException
     */
    public function createDraft(array $params): ManagedItem {
        $response = $this->client->send('POST', [$params['space_uid'], 'items'], APIClient::jsonWithout($params, 'space_uid'));

        return new ManagedItem($response['data']);
    }

    /**
     * Change an item. Only the fields sent change, and null empties one. Changes to a
     * live item wait until it is published.
     *
     * @param array{space_uid: string, item_id: int, name?: string, categories?: int[], one_liner?: string|null, detail_description?: string|null,
     *     agent_description?: string|null, slug?: string|null, sku?: string|null, stock?: int|null, price?: float|null,
     *     scratched_price?: float|null, external_url?: string|null, item_type_id?: int|null, parent_id?: int|null,
     *     scheduled_for_datetime?: string|null} $params
     * @return ManagedItem
     * @throws GarchiAPIException
     */
    public function updateDraft(array $params): ManagedItem {
        $response = $this->client->send('POST', [$params['space_uid'], 'items', $params['item_id'], 'update'], APIClient::jsonWithout($params, 'space_uid', 'item_id'));

        return new ManagedItem($response['data']);
    }

    /**
     * Put an item live with its unpublished changes.
     *
     * @param array{space_uid: string, item_id: int} $params
     * @return ManagedItem
     * @throws GarchiAPIException
     */
    public function publish(array $params): ManagedItem {
        $response = $this->client->send('POST', [$params['space_uid'], 'items', $params['item_id'], 'publish']);

        return new ManagedItem($response['data']);
    }

    /**
     * Set the images of an item from image assets of its space. An image the item stops
     * using is deleted from the media library when nothing else uses it.
     *
     * @param array{space_uid: string, item_id: int, main_image_asset_id?: string|null, other_image_asset_ids?: string[]} $params
     * @return ManagedItem
     * @throws GarchiAPIException
     */
    public function setImages(array $params): ManagedItem {
        $response = $this->client->send('POST', [$params['space_uid'], 'items', $params['item_id'], 'images'], APIClient::jsonWithout($params, 'space_uid', 'item_id'));

        return new ManagedItem($response['data']);
    }
}
