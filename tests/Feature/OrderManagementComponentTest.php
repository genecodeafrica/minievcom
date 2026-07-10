<?php

namespace Tests\Feature;

use App\Livewire\OrderManagementComponent;
use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;
use Tests\TestCase;

class OrderManagementComponentTest extends TestCase
{
    public function test_order_management_component_can_render(): void
    {
        $component = new OrderManagementComponent();

        $view = $component->render();

        $this->assertNotNull($view);
        $this->assertStringContainsString('Order Management', $view->render());
    }
}
