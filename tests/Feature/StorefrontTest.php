<?php

namespace Tests\Feature;

use App\Livewire\SingleProductComponent;
use App\Models\Product;
use Mockery;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    public function test_single_product_component_can_render_a_product(): void
    {
        $product = new Product([
            'id' => 1,
            'title' => 'Sample Product',
            'description' => 'A nice product',
            'price' => 19.99,
            'image' => null,
        ]);

        Product::shouldReceive('findOrFail')
            ->once()
            ->with(1)
            ->andReturn($product);

        $component = new SingleProductComponent();
        $component->mount(1);

        $view = $component->render()->render();

        $this->assertStringContainsString('Sample Product', $view);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }
}
