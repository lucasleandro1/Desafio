<?php

namespace Tests\Feature\Api;

use App\Models\Department;
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Bind repository interfaces to implementations for tests
        $this->app->bind(
            \App\Repositories\ItemRepositoryInterface::class,
            \App\Repositories\ItemRepository::class
        );
        $this->app->bind(
            \App\Repositories\DepartmentRepositoryInterface::class,
            \App\Repositories\DepartmentRepository::class
        );
    }

    public function test_can_list_items(): void
    {
        $departments = Department::factory(2)->create();
        Item::factory(5)->create(['department_id' => $departments->first()->id]);

        $response = $this->getJson('/api/items');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'name',
                            'description',
                            'price',
                            'price_raw',
                            'quantity',
                            'code',
                            'department_id',
                            'department',
                            'total_value',
                            'stock_status',
                            'created_at',
                            'updated_at',
                            'links'
                        ]
                    ],
                    'links',
                    'meta'
                ]);
    }

    public function test_can_create_item(): void
    {
        $department = Department::factory()->create();
        
        $itemData = [
            'name' => 'Notebook Dell',
            'description' => 'Notebook para desenvolvimento',
            'price' => 2500.50,
            'quantity' => 10,
            'code' => 'NB-001',
            'department_id' => $department->id
        ];

        $response = $this->postJson('/api/items', $itemData);

        $response->assertStatus(201)
                ->assertJson([
                    'message' => 'Item criado com sucesso.',
                    'data' => [
                        'name' => 'Notebook Dell',
                        'description' => 'Notebook para desenvolvimento',
                        'price_raw' => 2500.50,
                        'quantity' => 10,
                        'code' => 'NB-001',
                        'department_id' => $department->id
                    ]
                ]);

        $this->assertDatabaseHas('items', $itemData);
    }

    public function test_cannot_create_item_without_required_fields(): void
    {
        $response = $this->postJson('/api/items', [
            'description' => 'Item sem nome'
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['name', 'price', 'quantity', 'department_id']);
    }

    public function test_cannot_create_item_with_invalid_department(): void
    {
        $response = $this->postJson('/api/items', [
            'name' => 'Test Item',
            'price' => 100.00,
            'quantity' => 10,
            'department_id' => 999
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['department_id']);
    }

    public function test_cannot_create_item_with_duplicate_code(): void
    {
        $department = Department::factory()->create();
        Item::factory()->create(['code' => 'ITEM-001', 'department_id' => $department->id]);

        $response = $this->postJson('/api/items', [
            'name' => 'Another Item',
            'price' => 100.00,
            'quantity' => 5,
            'code' => 'ITEM-001',
            'department_id' => $department->id
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['code']);
    }

    public function test_can_show_item(): void
    {
        $department = Department::factory()->create();
        $item = Item::factory()->create(['department_id' => $department->id]);

        $response = $this->getJson("/api/items/{$item->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'data' => [
                        'id' => $item->id,
                        'name' => $item->name,
                        'description' => $item->description,
                        'price_raw' => (float) $item->price,
                        'quantity' => $item->quantity,
                        'code' => $item->code,
                        'department_id' => $item->department_id
                    ]
                ]);
    }

    public function test_returns_404_for_nonexistent_item(): void
    {
        $response = $this->getJson('/api/items/999');

        $response->assertStatus(404)
                ->assertJson([
                    'message' => 'Item não encontrado.'
                ]);
    }

    public function test_can_update_item(): void
    {
        $department = Department::factory()->create();
        $item = Item::factory()->create(['department_id' => $department->id]);
        
        $updateData = [
            'name' => 'Nome Atualizado',
            'price' => 300.00,
            'quantity' => 20
        ];

        $response = $this->putJson("/api/items/{$item->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Item atualizado com sucesso.',
                    'data' => [
                        'name' => 'Nome Atualizado',
                        'price_raw' => 300.00,
                        'quantity' => 20
                    ]
                ]);

        $this->assertDatabaseHas('items', array_merge(['id' => $item->id], $updateData));
    }

    public function test_can_delete_item(): void
    {
        $department = Department::factory()->create();
        $item = Item::factory()->create(['department_id' => $department->id]);

        $response = $this->deleteJson("/api/items/{$item->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Item excluído com sucesso.'
                ]);

        $this->assertSoftDeleted('items', ['id' => $item->id]);
    }

    public function test_can_search_items(): void
    {
        $department = Department::factory()->create();
        
        Item::factory()->create([
            'name' => 'Notebook Dell',
            'department_id' => $department->id
        ]);
        Item::factory()->create([
            'name' => 'Mouse Logitech',
            'department_id' => $department->id
        ]);

        $response = $this->getJson('/api/items?search=Notebook');

        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertCount(1, $data);
        $this->assertStringContainsString('Notebook', $data[0]['name']);
    }

    public function test_can_filter_items_by_department(): void
    {
        $department1 = Department::factory()->create();
        $department2 = Department::factory()->create();
        
        Item::factory(3)->create(['department_id' => $department1->id]);
        Item::factory(2)->create(['department_id' => $department2->id]);

        $response = $this->getJson("/api/items?department_id={$department1->id}");

        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertCount(3, $data);
        
        foreach ($data as $item) {
            $this->assertEquals($department1->id, $item['department_id']);
        }
    }

    public function test_can_get_low_stock_items(): void
    {
        $department = Department::factory()->create();
        
        Item::factory()->create(['quantity' => 5, 'department_id' => $department->id]);
        Item::factory()->create(['quantity' => 8, 'department_id' => $department->id]);
        Item::factory()->create(['quantity' => 50, 'department_id' => $department->id]);

        $response = $this->getJson('/api/items-low-stock');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'name',
                            'quantity',
                            'stock_status'
                        ]
                    ],
                    'meta' => [
                        'threshold',
                        'count'
                    ]
                ]);

        $data = $response->json('data');
        $this->assertCount(2, $data);
        
        foreach ($data as $item) {
            $this->assertLessThanOrEqual(10, $item['quantity']);
        }
    }

    public function test_can_update_item_stock(): void
    {
        $department = Department::factory()->create();
        $item = Item::factory()->create([
            'quantity' => 10,
            'department_id' => $department->id
        ]);

        // Test set operation
        $response = $this->patchJson("/api/items/{$item->id}/stock", [
            'quantity' => 20,
            'operation' => 'set'
        ]);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Estoque atualizado com sucesso.',
                    'data' => [
                        'quantity' => 20
                    ]
                ]);

        // Test add operation
        $response = $this->patchJson("/api/items/{$item->id}/stock", [
            'quantity' => 5,
            'operation' => 'add'
        ]);

        $response->assertStatus(200);
        $this->assertEquals(25, $response->json('data.quantity'));

        // Test subtract operation
        $response = $this->patchJson("/api/items/{$item->id}/stock", [
            'quantity' => 3,
            'operation' => 'subtract'
        ]);

        $response->assertStatus(200);
        $this->assertEquals(22, $response->json('data.quantity'));
    }

    public function test_cannot_update_stock_to_negative(): void
    {
        $department = Department::factory()->create();
        $item = Item::factory()->create([
            'quantity' => 5,
            'department_id' => $department->id
        ]);

        $response = $this->patchJson("/api/items/{$item->id}/stock", [
            'quantity' => 10,
            'operation' => 'subtract'
        ]);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'message',
                    'errors'
                ]);
    }

    public function test_can_get_items_by_department(): void
    {
        $department = Department::factory()->create();
        Item::factory(5)->create(['department_id' => $department->id]);

        $response = $this->getJson("/api/departments/{$department->id}/items");

        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertCount(5, $data);
        
        foreach ($data as $item) {
            $this->assertEquals($department->id, $item['department_id']);
        }
    }

    public function test_stock_status_is_calculated_correctly(): void
    {
        $department = Department::factory()->create();
        
        $lowStockItem = Item::factory()->create([
            'quantity' => 5,
            'department_id' => $department->id
        ]);
        $mediumStockItem = Item::factory()->create([
            'quantity' => 30,
            'department_id' => $department->id
        ]);
        $highStockItem = Item::factory()->create([
            'quantity' => 100,
            'department_id' => $department->id
        ]);

        $lowResponse = $this->getJson("/api/items/{$lowStockItem->id}");
        $mediumResponse = $this->getJson("/api/items/{$mediumStockItem->id}");
        $highResponse = $this->getJson("/api/items/{$highStockItem->id}");

        $this->assertEquals('low', $lowResponse->json('data.stock_status'));
        $this->assertEquals('medium', $mediumResponse->json('data.stock_status'));
        $this->assertEquals('high', $highResponse->json('data.stock_status'));
    }

    public function test_item_total_value_is_calculated_correctly(): void
    {
        $department = Department::factory()->create();
        $item = Item::factory()->create([
            'price' => 100.50,
            'quantity' => 3,
            'department_id' => $department->id
        ]);

        $response = $this->getJson("/api/items/{$item->id}");

        $this->assertEquals(301.50, $response->json('data.total_value_raw'));
        $this->assertEquals('301,50', $response->json('data.total_value'));
    }
}
