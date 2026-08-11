<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuItemApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_all_menu_items(): void
    {
        MenuItem::factory()->count(3)->create();

        $response = $this->getJson('/api/menu-items');

        $response->assertStatus(200)
            ->assertJsonCount(3);
    }

    public function test_can_create_a_menu_item(): void
    {
        $data = [
            'name' => 'Hamburguesa Clásica',
            'description' => 'Carne 100% de res con queso cheddar.',
            'price' => 15.00,
            'category' => 'Platos Fuertes',
            'is_available' => true,
        ];

        $response = $this->postJson('/api/menu-items', $data);

        $response->assertStatus(201)
            ->assertJsonPath('name', 'Hamburguesa Clásica')
            ->assertJsonPath('price', '15.00');

        $this->assertDatabaseHas('menu_items', ['name' => 'Hamburguesa Clásica']);
    }

    public function test_creation_fails_with_invalid_data(): void
    {
        $response = $this->postJson('/api/menu-items', [
            'name' => '',
            'price' => -5,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'price']);
    }

    public function test_can_show_a_menu_item(): void
    {
        $item = MenuItem::factory()->create();

        $this->getJson("/api/menu-items/{$item->id}")
            ->assertStatus(200)
            ->assertJsonPath('id', $item->id);
    }

    public function test_returns_404_when_menu_item_not_found(): void
    {
        $this->getJson('/api/menu-items/999')
            ->assertStatus(404);
    }

    public function test_can_update_a_menu_item(): void
    {
        $item = MenuItem::factory()->create(['price' => 10.00]);

        $response = $this->putJson("/api/menu-items/{$item->id}", [
            'price' => 13.50,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('price', '13.50');

        $this->assertDatabaseHas('menu_items', ['id' => $item->id, 'price' => 13.50]);
    }

    public function test_can_delete_a_menu_item(): void
    {
        $item = MenuItem::factory()->create();

        $this->deleteJson("/api/menu-items/{$item->id}")
            ->assertStatus(204);

        $this->assertDatabaseMissing('menu_items', ['id' => $item->id]);
    }

    public function test_can_filter_menu_items_by_category(): void
    {
        MenuItem::factory()->create(['category' => 'Postres']);
        MenuItem::factory()->count(2)->create(['category' => 'Entradas']);

        $response = $this->getJson('/api/menu-items/category/Postres');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonPath('0.category', 'Postres');
    }
}
