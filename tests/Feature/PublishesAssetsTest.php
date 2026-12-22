<?php

namespace Firefly\Test\Feature;

use Firefly\FireflyServiceProvider;
use Firefly\Test\TestCase;
use Illuminate\Support\ServiceProvider;

class PublishesAssetsTest extends TestCase
{
    public function test_assets_are_republished_automatically_on_composer_update()
    {
        $assets = ServiceProvider::pathsToPublish(FireflyServiceProvider::class, 'firefly-assets');

        $this->assertSame([public_path('vendor/firefly')], array_values($assets));
        $this->assertSame($assets, ServiceProvider::pathsToPublish(FireflyServiceProvider::class, 'laravel-assets'));
    }
}
