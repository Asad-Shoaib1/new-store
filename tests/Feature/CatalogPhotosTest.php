<?php

namespace Tests\Feature;

use App\Rules\StoreImageUrl;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class CatalogPhotosTest extends TestCase
{
    public function test_local_catalog_photos_and_external_urls_are_accepted(): void
    {
        foreach (['/media/catalog/abaya-black.jpg', 'https://example.com/bag.jpg'] as $value) {
            $this->assertTrue(Validator::make(['image' => $value], ['image' => [new StoreImageUrl]])->passes());
        }
    }

    public function test_unsafe_image_paths_are_rejected(): void
    {
        foreach (['javascript:alert(1)', '/media/catalog/../../secret.jpg', '//example.com/a.jpg'] as $value) {
            $this->assertFalse(Validator::make(['image' => $value], ['image' => [new StoreImageUrl]])->passes());
        }
    }
}
