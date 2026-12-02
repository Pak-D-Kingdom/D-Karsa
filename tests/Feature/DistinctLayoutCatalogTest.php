<?php

namespace Tests\Feature;

use App\Services\TemplateManager;
use Tests\TestCase;

class DistinctLayoutCatalogTest extends TestCase
{
    public function test_customer_catalog_only_contains_distinct_layouts_or_custom_request(): void
    {
        $catalog = TemplateManager::getCatalogThemes();

        $this->assertCount(48, $catalog);
        $this->assertContains('botanical-emerald', array_column($catalog, 'key'));
        $this->assertContains('orange-energy', array_column($catalog, 'key'));
        $this->assertContains('chibi-red', array_column($catalog, 'key'));
        $this->assertNotContains('jawa-wijaya-kusuma', array_column($catalog, 'key'));
    }
}
