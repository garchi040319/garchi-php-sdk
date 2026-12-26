<?php

namespace GarchiCMS\Wrappers;

use GarchiCMS\APIClient;
use GarchiCMS\Contracts\ItemType;
use GarchiCMS\Exceptions\GarchiAPIException;

/**
 * The blueprints for the kinds of items in a space, such as a product or an event.
 */
class ItemTypes {
    protected APIClient $client;

    public function __construct(APIClient $client) {
        $this->client = $client;
    }

    /**
     * The item types of a space with their fields.
     *
     * @param string $space_uid
     * @return ItemType[]
     * @throws GarchiAPIException
     */
    public function list(string $space_uid): array {
        $response = $this->client->send('GET', [$space_uid, 'item_types']);

        return array_map(fn(array $entry) => new ItemType($entry), $response['data']);
    }

    /**
     * Create an item type from your own fields (with a name), or from a ready-made template.
     *
     * @param array{space_uid: string, name?: string, description?: string|null, icon?: string|null, template?: string, fields?: array<int, array{label: string, kind: string, key?: string, required?: bool, help_text?: string|null, choices?: string[], group_fields?: array<int, array{label: string, kind: string, key?: string}>}>} $params
     * @return ItemType
     * @throws GarchiAPIException
     */
    public function create(array $params): ItemType {
        $response = $this->client->send('POST', [$params['space_uid'], 'item_types'], APIClient::jsonWithout($params, 'space_uid'));

        return new ItemType($response['data']);
    }
}
