<?php

namespace GarchiCMS\Wrappers;

use GarchiCMS\APIClient;
use GarchiCMS\Contracts\ManagedPage;
use GarchiCMS\Contracts\ManagedSection;
use GarchiCMS\Contracts\ManagedSectionTemplate;
use GarchiCMS\Contracts\PaginatedResponse;
use GarchiCMS\Exceptions\GarchiAPIException;
use GarchiCMS\Contracts\GarchiAsset;
use GarchiCMS\Contracts\GarchiPage;

/**
 * Wrapper for Headless API endpoints.
 */
class Headless {
    protected APIClient $client;

    public function __construct(APIClient $client) {
        $this->client = $client;
    }

    /**
     * Get an asset from a space.
     *
     * @param string $file_name The name of the file.
     * @param string $space_uid The UID of the space.
     * @return GarchiAsset
     * @throws \Exception
     */
    public function getAsset(string $file_name, string $space_uid): GarchiAsset {
        $response = $this->client->request('GET', "/space/assets/{$file_name}", [
            'query' => ['space_uid' => $space_uid]
        ]);

        if (isset($response['error'])) {
            throw new \Exception("API Error: " . $response['error']);
        }

        return new GarchiAsset($response);
    }

    /**
     * Get a page from the headless CMS.
     *
     * @param array $params GetPageParams.
     * @return GarchiPage
     * @throws \Exception
     */
    public function getPage(array $params): GarchiPage {
        $response = $this->client->request('POST', "/page", ['json' => $params]);

        if (isset($response['error'])) {
            throw new \Exception("API Error: " . $response['error']);
        }

        return new GarchiPage($response);
    }

    /**
     * Create or update section templates.
     *
     * @param array $params CreateOrUpdateSectionTemplateParams.
     * @return string
     * @throws \Exception
     */
    public function createOrUpdateSectionTemplates(array $params): string {
        $response = $this->client->request('POST', "/section_template", ['json' => $params]);

        if (isset($response['error'])) {
            throw new \Exception("API Error: " . $response['error']);
        }

        return $response['message'];
    }

    /**
     * Add a page to a space.
     *
     * @param array $params ['space_uid' => string, 'title' => string, 'path' => string, 'description' => string]
     * @return array
     * @throws \Exception
     */
    public function addPage(array $params): array {
        $payload = [
            'title' => $params['title'],
            'path' => $params['path'],
            'description' => $params['description'],
        ];

        $response = $this->client->request('POST', "/space/{$params['space_uid']}/create_page", [
            'json' => $payload
        ]);

        if (isset($response['error'])) {
            throw new \Exception($response['error']);
        }

        return $response;
    }

    /**
     * Add a blank section to a page.
     *
     * @param array $params ['page_id' => string, 'section_template_id' => string, 'parent_id' => string|null]
     * @return array
     * @throws \Exception
     */
    public function addBlankSectionToPage(array $params): array {
        $payload = [
            'section_template_id' => $params['section_template_id'],
            'page_id' => $params['page_id'],
        ];

        if (!empty($params['parent_id'])) {
            $payload['parent_id'] = $params['parent_id'];
        }

        $response = $this->client->request('POST', "/page/add_blank_section", [
            'json' => $payload
        ]);

        if (isset($response['error'])) {
            throw new \Exception($response['error']);
        }

        return $response;
    }

    /**
     * Every page of a space, whether it is live, and whether it has unpublished changes.
     *
     * @param array{space_uid: string, size?: int, page?: int} $params
     * @return PaginatedResponse<ManagedPage>
     * @throws GarchiAPIException
     */
    public function listPagesWithStatus(array $params): PaginatedResponse {
        $response = $this->client->send('GET', [$params['space_uid'], 'pages', 'status'], APIClient::queryWithout($params, 'space_uid'));

        return new PaginatedResponse($response, ManagedPage::class);
    }

    /**
     * A page as it is being edited, with every field of every section, including
     * the empty ones. Use getPage() for what the live site shows.
     *
     * @param array{space_uid: string, page_id: string, language_id?: string} $params
     * @return ManagedPage
     * @throws GarchiAPIException
     */
    public function getPageForEditing(array $params): ManagedPage {
        $response = $this->client->send('GET', [$params['space_uid'], 'pages', $params['page_id']], APIClient::queryWithout($params, 'space_uid', 'page_id'));

        return new ManagedPage($response['data']);
    }

    /**
     * Change the details of a page. The live site changes when the page is published.
     *
     * @param array{space_uid: string, page_id: string, title?: string, description?: string, path?: string, json_ld?: string|null, agent_description?: string|null} $params
     * @return ManagedPage
     * @throws GarchiAPIException
     */
    public function updatePage(array $params): ManagedPage {
        $response = $this->client->send('POST', [$params['space_uid'], 'pages', $params['page_id'], 'update'], APIClient::jsonWithout($params, 'space_uid', 'page_id'));

        return new ManagedPage($response['data']);
    }

    /**
     * Put a page live with all of its changes. This changes the live site straight away.
     *
     * @param array{space_uid: string, page_id: string} $params
     * @return ManagedPage
     * @throws GarchiAPIException
     */
    public function publishPage(array $params): ManagedPage {
        $response = $this->client->send('POST', [$params['space_uid'], 'pages', $params['page_id'], 'publish']);

        return new ManagedPage($response['data']);
    }

    /**
     * Add a section to a page, and fill it in the same request if you like. Name the
     * template with section_template_id or section_template. In fields, a media field
     * takes an asset id and every other field takes text.
     *
     * @param array{space_uid: string, page_id: string, section_template_id?: string, section_template?: string, parent_id?: string|null, position?: int, fields?: array<string, string|int|float|bool|null>, language_id?: string} $params
     * @return ManagedSection
     * @throws GarchiAPIException
     */
    public function addSection(array $params): ManagedSection {
        $response = $this->client->send('POST', [$params['space_uid'], 'pages', $params['page_id'], 'sections'], APIClient::jsonWithout($params, 'space_uid', 'page_id'));

        return new ManagedSection($response['data']);
    }

    /**
     * Change the content of a section. Only the fields sent change; null empties one.
     *
     * @param array{space_uid: string, page_id: string, section_id: string, fields: array<string, string|int|float|bool|null>, language_id?: string} $params
     * @return ManagedSection
     * @throws GarchiAPIException
     */
    public function updateSectionContent(array $params): ManagedSection {
        $response = $this->client->send('POST', [$params['space_uid'], 'pages', $params['page_id'], 'sections', $params['section_id'], 'content'], APIClient::jsonWithout($params, 'space_uid', 'page_id', 'section_id'));

        return new ManagedSection($response['data']);
    }

    /**
     * Move a section among the sections next to it. The first place is 0.
     *
     * @param array{space_uid: string, page_id: string, section_id: string, position: int} $params
     * @return ManagedSection
     * @throws GarchiAPIException
     */
    public function moveSection(array $params): ManagedSection {
        $response = $this->client->send('POST', [$params['space_uid'], 'pages', $params['page_id'], 'sections', $params['section_id'], 'move'], APIClient::jsonWithout($params, 'space_uid', 'page_id', 'section_id'));

        return new ManagedSection($response['data']);
    }

    /**
     * Delete a section with everything inside it.
     *
     * @param array{space_uid: string, page_id: string, section_id: string} $params
     * @return string A message saying what happened.
     * @throws GarchiAPIException
     */
    public function deleteSection(array $params): string {
        $response = $this->client->send('POST', [$params['space_uid'], 'pages', $params['page_id'], 'sections', $params['section_id'], 'delete']);

        return $response['message'];
    }

    /**
     * Add one section template and leave the others as they are.
     * createOrUpdateSectionTemplates() replaces the whole set.
     *
     * @param array{space_uid: string, name: string, description?: string|null, agent_description?: string|null, props?: array<int, array{key: string, type: string, allowed_values?: string|null, show_as?: string|null}>} $params
     * @return ManagedSectionTemplate
     * @throws GarchiAPIException
     */
    public function createSectionTemplate(array $params): ManagedSectionTemplate {
        $response = $this->client->send('POST', [$params['space_uid'], 'section_templates'], APIClient::jsonWithout($params, 'space_uid'));

        return new ManagedSectionTemplate($response['data']);
    }

    /**
     * Change one field of a section template, for every section built from it.
     *
     * @param array{space_uid: string, section_template_id: string, prop_id: string, key?: string, type?: string, allowed_values?: string|null, show_as?: string|null} $params
     * @return ManagedSectionTemplate
     * @throws GarchiAPIException
     */
    public function updateSectionTemplateProp(array $params): ManagedSectionTemplate {
        $response = $this->client->send('POST', [$params['space_uid'], 'section_templates', $params['section_template_id'], 'props', $params['prop_id'], 'update'], APIClient::jsonWithout($params, 'space_uid', 'section_template_id', 'prop_id'));

        return new ManagedSectionTemplate($response['data']);
    }
}
