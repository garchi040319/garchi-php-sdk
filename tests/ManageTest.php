<?php

namespace GarchiCMS\Tests;

use GarchiCMS\Exceptions\GarchiAPIException;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/MocksGarchi.php';

/**
 * Managing the content of a space. Every response is mocked: nothing here
 * reaches the network or a real account.
 */
class ManageTest extends TestCase {
    use MocksGarchi;

    /** Module, method, argument, HTTP method, address, and the query (GET) or body (POST) it must send. */
    public function requests(): array {
        return [
            'headless->listPagesWithStatus' => ['headless', 'listPagesWithStatus', ['space_uid' => 'space-1', 'size' => 10], 'GET', '/space/space-1/pages/status', ['size' => '10']],
            'headless->addSection' => ['headless', 'addSection', ['space_uid' => 'space-1', 'page_id' => '00000000-0000-0000-0000-000000000101', 'section_template' => 'Hero', 'position' => 0, 'fields' => ['title' => 'First', 'image' => '00000000-0000-0000-0000-000000000121', 'layout' => 'left']], 'POST', '/space/space-1/pages/00000000-0000-0000-0000-000000000101/sections', ['section_template' => 'Hero', 'position' => 0, 'fields' => ['title' => 'First', 'image' => '00000000-0000-0000-0000-000000000121', 'layout' => 'left']]],
            'headless->updateSectionContent' => ['headless', 'updateSectionContent', ['space_uid' => 'space-1', 'page_id' => '00000000-0000-0000-0000-000000000101', 'section_id' => '00000000-0000-0000-0000-000000000113', 'fields' => ['title' => 'Changed', 'image' => null]], 'POST', '/space/space-1/pages/00000000-0000-0000-0000-000000000101/sections/00000000-0000-0000-0000-000000000113/content', ['fields' => ['title' => 'Changed', 'image' => null]]],
            'headless->moveSection' => ['headless', 'moveSection', ['space_uid' => 'space-1', 'page_id' => '00000000-0000-0000-0000-000000000101', 'section_id' => '00000000-0000-0000-0000-000000000113', 'position' => 0], 'POST', '/space/space-1/pages/00000000-0000-0000-0000-000000000101/sections/00000000-0000-0000-0000-000000000113/move', ['position' => 0]],
            'headless->getPageForEditing' => ['headless', 'getPageForEditing', ['space_uid' => 'space-1', 'page_id' => '00000000-0000-0000-0000-000000000101', 'language_id' => 'fr'], 'GET', '/space/space-1/pages/00000000-0000-0000-0000-000000000101', ['language_id' => 'fr']],
            'headless->publishPage' => ['headless', 'publishPage', ['space_uid' => 'space-1', 'page_id' => '00000000-0000-0000-0000-000000000101'], 'POST', '/space/space-1/pages/00000000-0000-0000-0000-000000000101/publish', []],
            'headless->updatePage' => ['headless', 'updatePage', ['space_uid' => 'space-1', 'page_id' => '00000000-0000-0000-0000-000000000101', 'title' => 'New title', 'json_ld' => null], 'POST', '/space/space-1/pages/00000000-0000-0000-0000-000000000101/update', ['title' => 'New title', 'json_ld' => null]],
            'headless->deleteSection' => ['headless', 'deleteSection', ['space_uid' => 'space-1', 'page_id' => '00000000-0000-0000-0000-000000000101', 'section_id' => '00000000-0000-0000-0000-000000000113'], 'POST', '/space/space-1/pages/00000000-0000-0000-0000-000000000101/sections/00000000-0000-0000-0000-000000000113/delete', []],
            'headless->createSectionTemplate' => ['headless', 'createSectionTemplate', ['space_uid' => 'space-1', 'name' => 'Banner', 'props' => [['key' => 'side', 'type' => 'select', 'allowed_values' => 'left,right', 'show_as' => 'buttons']]], 'POST', '/space/space-1/section_templates', ['name' => 'Banner', 'props' => [['key' => 'side', 'type' => 'select', 'allowed_values' => 'left,right', 'show_as' => 'buttons']]]],
            'headless->updateSectionTemplateProp' => ['headless', 'updateSectionTemplateProp', ['space_uid' => 'space-1', 'section_template_id' => '00000000-0000-0000-0000-000000000111', 'prop_id' => '00000000-0000-0000-0000-000000000112', 'key' => 'heading'], 'POST', '/space/space-1/section_templates/00000000-0000-0000-0000-000000000111/props/00000000-0000-0000-0000-000000000112/update', ['key' => 'heading']],
            'dataItem->listWithStatus' => ['dataItem', 'listWithStatus', ['space_uid' => 'space-1', 'search' => 'oak', 'status' => 'not_live'], 'GET', '/space/space-1/items/status', ['search' => 'oak', 'status' => 'not_live']],
            'dataItem->createDraft' => ['dataItem', 'createDraft', ['space_uid' => 'space-1', 'name' => 'Lamp', 'categories' => [100], 'price' => 19.5, 'stock' => 0, 'item_type_id' => 1, 'parent_id' => 10], 'POST', '/space/space-1/items', ['name' => 'Lamp', 'categories' => [100], 'price' => 19.5, 'stock' => 0, 'item_type_id' => 1, 'parent_id' => 10]],
            'dataItem->updateDraft' => ['dataItem', 'updateDraft', ['space_uid' => 'space-1', 'item_id' => 10, 'one_liner' => 'Solid', 'sku' => null], 'POST', '/space/space-1/items/10/update', ['one_liner' => 'Solid', 'sku' => null]],
            'dataItem->setImages' => ['dataItem', 'setImages', ['space_uid' => 'space-1', 'item_id' => 10, 'main_image_asset_id' => '00000000-0000-0000-0000-000000000121', 'other_image_asset_ids' => []], 'POST', '/space/space-1/items/10/images', ['main_image_asset_id' => '00000000-0000-0000-0000-000000000121', 'other_image_asset_ids' => []]],
            'dataItem->publish' => ['dataItem', 'publish', ['space_uid' => 'space-1', 'item_id' => 10], 'POST', '/space/space-1/items/10/publish', []],
            'dataItem->getForEditing' => ['dataItem', 'getForEditing', ['space_uid' => 'space-1', 'item_id' => 10], 'GET', '/space/space-1/items/10/draft', []],
            'asset->list' => ['asset', 'list', ['space_uid' => 'space-1', 'search' => 'logo', 'type' => 'image'], 'GET', '/space/space-1/assets', ['search' => 'logo', 'type' => 'image']],
            'asset->editImage' => ['asset', 'editImage', ['space_uid' => 'space-1', 'asset_id' => '01a2afe0-a3d9-770e-a921-4683d61538ce', 'crop' => ['x' => 0, 'y' => 0, 'width' => 5, 'height' => 5]], 'POST', '/space/space-1/assets/01a2afe0-a3d9-770e-a921-4683d61538ce/edit', ['crop' => ['x' => 0, 'y' => 0, 'width' => 5, 'height' => 5]]],
            'asset->generateImage' => ['asset', 'generateImage', ['space_uid' => 'space-1', 'prompt' => 'A coat', 'orientation' => 'square'], 'POST', '/space/space-1/images/generate', ['prompt' => 'A coat', 'orientation' => 'square']],
            'social->listChannels' => ['social', 'listChannels', 'space-1', 'GET', '/space/space-1/social/channels', []],
            'social->createPost' => ['social', 'createPost', ['space_uid' => 'space-1', 'body' => 'New', 'channel_ids' => ['00000000-0000-0000-0000-000000000131'], 'media' => [['source' => 'space_asset', 'id' => '00000000-0000-0000-0000-000000000121', 'alt_text' => 'x']], 'source_type' => 'data_item', 'source_id' => 10], 'POST', '/space/space-1/social/posts', ['body' => 'New', 'channel_ids' => ['00000000-0000-0000-0000-000000000131'], 'media' => [['source' => 'space_asset', 'id' => '00000000-0000-0000-0000-000000000121', 'alt_text' => 'x']], 'source_type' => 'data_item', 'source_id' => 10]],
            'social->updatePost' => ['social', 'updatePost', ['space_uid' => 'space-1', 'post_id' => '01a2afe0-a3eb-7a7e-ba0c-6255b5cc08af', 'body' => 'Newer', 'media' => []], 'POST', '/space/space-1/social/posts/01a2afe0-a3eb-7a7e-ba0c-6255b5cc08af/update', ['body' => 'Newer', 'media' => []]],
            'social->requestApproval' => ['social', 'requestApproval', ['space_uid' => 'space-1', 'post_id' => '01a2afe0-a3eb-7a7e-ba0c-6255b5cc08af'], 'POST', '/space/space-1/social/posts/01a2afe0-a3eb-7a7e-ba0c-6255b5cc08af/request_approval', []],
            'social->getPost' => ['social', 'getPost', ['space_uid' => 'space-1', 'post_id' => '01a2afe0-a3eb-7a7e-ba0c-6255b5cc08af'], 'GET', '/space/space-1/social/posts/01a2afe0-a3eb-7a7e-ba0c-6255b5cc08af', []],
            'social->listPosts' => ['social', 'listPosts', ['space_uid' => 'space-1', 'status' => 'pending_approval'], 'GET', '/space/space-1/social/posts', ['status' => 'pending_approval']],
            'space->addLanguage' => ['space', 'addLanguage', ['space_uid' => 'space-1', 'language_id' => 'de'], 'POST', '/space/space-1/languages', ['language_id' => 'de']],
            'space->listLanguages' => ['space', 'listLanguages', 'space-1', 'GET', '/space/space-1/languages', []],
            'space->addWebhook' => ['space', 'addWebhook', ['space_uid' => 'space-1', 'entity' => 'pages', 'url' => 'https://example.com/hook'], 'POST', '/space/space-1/webhooks', ['entity' => 'pages', 'url' => 'https://example.com/hook']],
            'space->updateBrandVoice' => ['space', 'updateBrandVoice', ['space_uid' => 'space-1', 'guide' => 'Short.', 'answers' => ['tones' => ['Warm'], 'spelling' => 'british']], 'POST', '/space/space-1/brand_voice', ['guide' => 'Short.', 'answers' => ['tones' => ['Warm'], 'spelling' => 'british']]],
            'space->getBrandVoice' => ['space', 'getBrandVoice', 'space-1', 'GET', '/space/space-1/brand_voice', []],
            'space->getCalendar' => ['space', 'getCalendar', ['space_uid' => 'space-1', 'from' => '2027-01-01', 'to' => '2027-01-31', 'sources' => ['data_item', 'page'], 'kinds' => ['updated']], 'GET', '/space/space-1/calendar', ['from' => '2027-01-01', 'to' => '2027-01-31', 'sources' => 'data_item,page', 'kinds' => 'updated']],
            'itemTypes->create' => ['itemTypes', 'create', ['space_uid' => 'space-1', 'name' => 'Coat', 'fields' => [['label' => 'Colour', 'kind' => 'choice', 'choices' => ['Navy']], ['label' => 'Size', 'kind' => 'group', 'group_fields' => [['label' => 'Width', 'kind' => 'number']]]]], 'POST', '/space/space-1/item_types', ['name' => 'Coat', 'fields' => [['label' => 'Colour', 'kind' => 'choice', 'choices' => ['Navy']], ['label' => 'Size', 'kind' => 'group', 'group_fields' => [['label' => 'Width', 'kind' => 'number']]]]]],
            'itemTypes->list' => ['itemTypes', 'list', 'space-1', 'GET', '/space/space-1/item_types', []],
            'contentChecks->run' => ['contentChecks', 'run', ['space_uid' => 'space-1', 'url' => 'https://example.com/a'], 'POST', '/space/space-1/content_checks', ['url' => 'https://example.com/a']],
            'contentChecks->list' => ['contentChecks', 'list', ['space_uid' => 'space-1'], 'GET', '/space/space-1/content_checks', []],
            'contentChecks->get' => ['contentChecks', 'get', ['space_uid' => 'space-1', 'check_id' => '00000000-0000-0000-0000-000000000151'], 'GET', '/space/space-1/content_checks/00000000-0000-0000-0000-000000000151', []],
            'contentChecks->update' => ['contentChecks', 'update', ['space_uid' => 'space-1', 'check_id' => '00000000-0000-0000-0000-000000000151', 'ignore' => ['f1']], 'POST', '/space/space-1/content_checks/00000000-0000-0000-0000-000000000151/update', ['ignore' => ['f1']]],
        ];
    }

    public function test_every_method_sends_the_request_the_api_expects(): void {
        foreach ($this->requests() as $name => [$module, $method, $argument, $verb, $path, $data]) {
            $this->sent = [];
            $garchi = $this->garchi(new Response(200, [], '{"data": [], "message": "Done."}'));
            $garchi->$module->$method($argument);
            $request = $this->sent[0]['request'];

            $this->assertSame($verb, $request->getMethod(), $name);
            $this->assertSame('https://garchi.co.uk/api/v2' . $path, (string) $request->getUri()->withQuery(''), $name);
            parse_str($request->getUri()->getQuery(), $query);
            $this->assertEquals($data, $verb === 'GET' ? $query : (json_decode((string) $request->getBody(), true) ?? []), $name);
        }
    }

    public function test_a_response_becomes_typed_objects(): void {
        $page = $this->garchi(new Response(200, [], json_encode(['data' => [
            'id' => 'p1', 'title' => 'Home', 'path' => '/', 'description' => null, 'is_live' => true, 'has_unpublished_changes' => true, 'live_path' => '/',
            'sections' => [['id' => 's1', 'name' => 'Hero', 'section_template_id' => 't1', 'parent_id' => null, 'position' => 0,
                'fields' => [['id' => 'f1', 'key' => 'heading', 'type' => 'text', 'value' => null]],
                'children' => [['id' => 's2', 'name' => 'Card', 'section_template_id' => 't2', 'position' => 0]]]],
        ]])))->headless->getPageForEditing(['space_uid' => 'space-1', 'page_id' => 'p1']);

        $this->assertTrue($page->has_unpublished_changes);
        $this->assertNull($page->description);
        $this->assertSame('heading', $page->sections[0]->fields[0]->key);
        $this->assertNull($page->sections[0]->fields[0]->value);
        $this->assertSame('Card', $page->sections[0]->children[0]->name);
    }

    public function test_a_refusal_is_thrown_with_its_status_and_details(): void {
        $garchi = $this->garchi(new Response(422, [], '{"message": "The allowance is used up.", "errors": {"limit": ["The allowance is used up."]}, "plan_limit": {"limit": 10}}'), new Response(502, [], 'Bad gateway'));

        try {
            $garchi->dataItem->createDraft(['space_uid' => 'space-1', 'name' => 'Lamp', 'categories' => [1]]);
            $this->fail('The refusal was not thrown.');
        } catch (GarchiAPIException $e) {
            $this->assertSame('The allowance is used up.', $e->getMessage());
            $this->assertSame(422, $e->getStatus());
            $this->assertArrayHasKey('limit', $e->getErrors());
            $this->assertSame(10, $e->getBody()['plan_limit']['limit']);
        }

        try {
            $garchi->dataItem->publish(['space_uid' => 'space-1', 'item_id' => 1]);
            $this->fail('The refusal was not thrown.');
        } catch (GarchiAPIException $e) {
            $this->assertSame(502, $e->getStatus());
            $this->assertSame([], $e->getErrors());
        }
    }

    public function test_an_upload_sends_the_file(): void {
        $file = tempnam(sys_get_temp_dir(), 'garchi');
        file_put_contents($file, 'file content');

        try {
            $asset = $this->garchi(new Response(201, [], '{"data": {"id": "a1", "name": "logo.png"}}'))
                ->asset->upload(['space_uid' => 'space-1', 'file' => $file, 'name' => 'logo.png', 'agent_description' => 'Our logo']);
        } finally {
            unlink($file);
        }

        $request = $this->sent[0]['request'];
        $this->assertSame('logo.png', $asset->name);
        $this->assertStringStartsWith('multipart/form-data; boundary=', $request->getHeaderLine('Content-Type'));
        $this->assertStringContainsString('filename="logo.png"', (string) $request->getBody());
        $this->assertStringContainsString('file content', (string) $request->getBody());
        $this->assertStringContainsString('Our logo', (string) $request->getBody());
    }

    public function test_a_missing_file_is_refused_before_anything_is_sent(): void {
        $this->expectException(\InvalidArgumentException::class);
        $this->garchi()->asset->upload(['space_uid' => 'space-1', 'file' => '/no/such/file.png']);
    }

    public function test_ids_cannot_change_the_address(): void {
        $this->garchi(new Response(200, [], '{"data": []}'))->headless->publishPage(['space_uid' => 'a/b', 'page_id' => '../c']);

        $this->assertSame('/api/v2/space/a%2Fb/pages/..%2Fc/publish', $this->sent[0]['request']->getUri()->getPath());
    }
}
