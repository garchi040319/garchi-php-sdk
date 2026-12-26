<?php

namespace GarchiCMS\Tests;

use GarchiCMS\Exceptions\GarchiAPIException;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/MocksGarchi.php';

/**
 * Methods read responses in the shape the API sends them. Everything is
 * mocked: nothing here reaches the network or a real account.
 */
class WrappersTest extends TestCase {
    use MocksGarchi;

    public function test_pages_and_section_templates_are_plain_lists(): void {
        $garchi = $this->garchi(
            new Response(200, [], '[{"id": "p1", "title": "Home", "slug": "/", "description": null, "image": null, "sections": []}]'),
            new Response(200, [], '[{"id": "t1", "name": "Hero", "props": []}]')
        );

        $pages = $garchi->space->listPages('space-1');
        $this->assertCount(1, $pages);
        $this->assertSame('Home', $pages[0]->title);
        $this->assertSame('Hero', $garchi->space->listSectionTemplates('space-1')[0]['name']);
    }

    public function test_a_new_page_and_section_are_returned(): void {
        $garchi = $this->garchi(new Response(201, [], '{"id": "p1", "title": "Home"}'), new Response(200, [], '{"id": "s1", "name": "Hero"}'));

        $this->assertSame('p1', $garchi->headless->addPage(['space_uid' => 'space-1', 'title' => 'Home', 'path' => '/', 'description' => 'x'])['id']);
        $this->assertSame('s1', $garchi->headless->addBlankSectionToPage(['page_id' => 'p1', 'section_template_id' => 't1'])['id']);
    }

    public function test_updating_section_templates_returns_the_message(): void {
        $garchi = $this->garchi(new Response(200, [], '{"message": "Section templates updated successfully"}'));

        $this->assertSame('Section templates updated successfully', $garchi->headless->createOrUpdateSectionTemplates(['space_uid' => 'space-1', 'section_templates' => []]));
    }

    public function test_a_category_has_its_id(): void {
        $garchi = $this->garchi(new Response(200, [], '{"data": [{"id": 44, "name": "Coats"}]}'));

        $this->assertSame(44, $garchi->category->getAll()[0]->category_id);
    }

    public function test_a_space_is_deleted_with_the_method_the_api_accepts(): void {
        $garchi = $this->garchi(new Response(200, [], '{"data": "Space details deleted successfully"}'));

        $this->assertSame('Space details deleted successfully', $garchi->space->delete('space-1'));
        $this->assertSame('POST', $this->sent[0]['request']->getMethod());
    }

    public function test_an_item_has_its_attributes(): void {
        $garchi = $this->garchi(new Response(200, [], '{"data": [{"item_id": 1, "name": "Coat", "attributes": [{"id": 5, "name": "Size", "min": "1", "options": [{"id": 7, "sku": null, "name": "Large", "price": 10}]}]}]}'));

        $attribute = $garchi->dataItem->get(['item' => 1])->attributes[0];
        $this->assertSame('Size', $attribute->name);
        $this->assertSame('Large', $attribute->options[0]['name']);
    }

    public function test_a_refused_item_or_category_request_can_be_caught(): void {
        $refusal = fn() => new Response(422, [], '{"message": "The name field is required."}');

        foreach (['dataItem', 'category'] as $module) {
            try {
                $this->garchi($refusal())->$module->create(['space_uid' => 'space-1']);
                $this->fail('The refusal was not thrown.');
            } catch (\Exception $e) {
                $this->assertInstanceOf(GarchiAPIException::class, $e);
                $this->assertSame('API Error: The name field is required.', $e->getMessage());
                $this->assertSame(422, $e->getStatus());
            }
        }
    }

    public function test_update_with_status_still_returns_a_refusal(): void {
        $result = $this->garchi(new Response(409, [], '{"message": "Nothing was published."}'))->dataItem->updateWithStatus(['item_id' => 1]);

        $this->assertSame(409, $result['status']);
        $this->assertSame('Nothing was published.', $result['message']);
    }
}
