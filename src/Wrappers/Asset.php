<?php

namespace GarchiCMS\Wrappers;

use GarchiCMS\APIClient;
use GarchiCMS\Contracts\ManagedAsset;
use GarchiCMS\Contracts\PaginatedResponse;
use GarchiCMS\Exceptions\GarchiAPIException;

/**
 * The media library of a space.
 */
class Asset {
    protected APIClient $client;

    public function __construct(APIClient $client) {
        $this->client = $client;
    }

    /**
     * The files of a space, newest first. The type is image, video, pdf or document.
     *
     * @param array{space_uid: string, search?: string, type?: string, size?: int, page?: int} $params
     * @return PaginatedResponse<ManagedAsset>
     * @throws GarchiAPIException
     */
    public function list(array $params): PaginatedResponse {
        $response = $this->client->send('GET', [$params['space_uid'], 'assets'], APIClient::queryWithout($params, 'space_uid'));

        return new PaginatedResponse($response, ManagedAsset::class);
    }

    /**
     * Upload a file from its path. Images, PDFs and Office files can be up to
     * 35 MB, TXT and CSV files up to 5 MB.
     *
     * @param array{space_uid: string, file: string, name?: string, agent_description?: string} $params
     * @return ManagedAsset
     * @throws GarchiAPIException
     * @throws \InvalidArgumentException when the file cannot be read
     */
    public function upload(array $params): ManagedAsset {
        if (!is_file($params['file']) || !is_readable($params['file'])) {
            throw new \InvalidArgumentException("The file {$params['file']} cannot be read.");
        }

        $multipart = [[
            'name' => 'file',
            'contents' => fopen($params['file'], 'r'),
            'filename' => $params['name'] ?? basename($params['file']),
        ]];

        foreach (['name', 'agent_description'] as $field) {
            if (isset($params[$field])) {
                $multipart[] = ['name' => $field, 'contents' => $params[$field]];
            }
        }

        $response = $this->client->send('POST', [$params['space_uid'], 'assets'], ['multipart' => $multipart]);

        return new ManagedAsset($response['data']);
    }

    /**
     * Save an edited copy of an image. The original is not changed. Part of Garchi Pro.
     *
     * @param array{space_uid: string, asset_id: string, name?: string, crop?: array{x: int|float, y: int|float, width: int|float, height: int|float}, preset?: string, brightness?: int, contrast?: int, filter?: string} $params
     * @return ManagedAsset
     * @throws GarchiAPIException
     */
    public function editImage(array $params): ManagedAsset {
        $response = $this->client->send('POST', [$params['space_uid'], 'assets', $params['asset_id'], 'edit'], APIClient::jsonWithout($params, 'space_uid', 'asset_id'));

        return new ManagedAsset($response['data']);
    }

    /**
     * Create an image with AI and save it as an asset. The orientation is landscape,
     * portrait or square. Counts towards the AI images of the plan, and can take a minute.
     *
     * @param array{space_uid: string, prompt: string, orientation: string} $params
     * @return ManagedAsset
     * @throws GarchiAPIException
     */
    public function generateImage(array $params): ManagedAsset {
        $response = $this->client->send('POST', [$params['space_uid'], 'images', 'generate'], APIClient::jsonWithout($params, 'space_uid'));

        return new ManagedAsset($response['data']);
    }
}
