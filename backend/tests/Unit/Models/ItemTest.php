<?php

namespace Tests\Unit\Models;

use App\Models\Department;
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItemTest extends TestCase
{
    use RefreshDatabase;

    public function test_item_can_be_created(): void
    {
        $department = Department::factory()->create();
        
        $itemData = [
            'name' => 'Notebook Dell',
            'description' => 'Notebook para desenvolvimento',
            'price' => 2500.00,
            'quantity' => 10,
            'code' => 'NB-001',
            'department_id' => $department->id
        ];

        $item = Item::create($itemData);

        $this->assertInstanceOf(Item::class, $item);
        $this->assertEquals('Notebook Dell', $item->name);
        $this->assertEquals(2500.00, $item->price);
        $this->assertEquals(10, $item->quantity);
        $this->assertEquals('NB-001', $item->code);
        $this->assertEquals($department->id, $item->department_id);
        $this->assertDatabaseHas('items', $itemData);
    }

    public function test_item_belongs_to_department(): void
    {
        $department = Department::factory()->create();
        $item = Item::factory()->create(['department_id' => $department->id]);

        $this->assertInstanceOf(Department::class, $item->department);
        $this->assertEquals($department->id, $item->department->id);
        $this->assertEquals($department->name, $item->department->name);
    }

    public function test_item_search_scope(): void
    {
        $department = Department::factory()->create();
        
        Item::factory()->create([
            'name' => 'Notebook Dell',
            'description' => 'Laptop para desenvolvimento',
            'code' => 'NB-001',
            'department_id' => $department->id
        ]);
        
        Item::factory()->create([
            'name' => 'Mouse Logitech',
            'description' => 'Mouse óptico',
            'code' => 'MS-001',
            'department_id' => $department->id
        ]);

        // Search by name
        $results = Item::search('Notebook')->get();
        $this->assertCount(1, $results);
        $this->assertEquals('Notebook Dell', $results->first()->name);

        // Search by description
        $results = Item::search('desenvolvimento')->get();
        $this->assertCount(1, $results);
        $this->assertEquals('Notebook Dell', $results->first()->name);

        // Search by code
        $results = Item::search('MS-001')->get();
        $this->assertCount(1, $results);
        $this->assertEquals('Mouse Logitech', $results->first()->name);
    }

    public function test_item_by_department_scope(): void
    {
        $department1 = Department::factory()->create();
        $department2 = Department::factory()->create();
        
        $items1 = Item::factory(3)->create(['department_id' => $department1->id]);
        $items2 = Item::factory(2)->create(['department_id' => $department2->id]);

        $results = Item::byDepartment($department1->id)->get();
        $this->assertCount(3, $results);
        
        foreach ($results as $item) {
            $this->assertEquals($department1->id, $item->department_id);
        }
    }

    public function test_item_price_between_scope(): void
    {
        $department = Department::factory()->create();
        
        Item::factory()->create(['price' => 100.00, 'department_id' => $department->id]);
        Item::factory()->create(['price' => 500.00, 'department_id' => $department->id]);
        Item::factory()->create(['price' => 1000.00, 'department_id' => $department->id]);
        Item::factory()->create(['price' => 1500.00, 'department_id' => $department->id]);

        $results = Item::priceBetween(200.00, 1200.00)->get();
        $this->assertCount(2, $results);
        
        foreach ($results as $item) {
            $this->assertGreaterThanOrEqual(200.00, $item->price);
            $this->assertLessThanOrEqual(1200.00, $item->price);
        }
    }

    public function test_item_low_stock_scope(): void
    {
        $department = Department::factory()->create();
        
        Item::factory()->create(['quantity' => 5, 'department_id' => $department->id]);
        Item::factory()->create(['quantity' => 10, 'department_id' => $department->id]);
        Item::factory()->create(['quantity' => 15, 'department_id' => $department->id]);
        Item::factory()->create(['quantity' => 50, 'department_id' => $department->id]);

        $results = Item::lowStock()->get();
        $this->assertCount(2, $results);
        
        foreach ($results as $item) {
            $this->assertLessThanOrEqual(10, $item->quantity);
        }

        // Test custom threshold
        $results = Item::lowStock(6)->get();
        $this->assertCount(1, $results);
        $this->assertEquals(5, $results->first()->quantity);
    }

    public function test_item_fillable_attributes(): void
    {
        $item = new Item();
        $expected = ['name', 'description', 'price', 'quantity', 'department_id', 'code'];
        
        $this->assertEquals($expected, $item->getFillable());
    }

    public function test_item_casts(): void
    {
        $item = new Item();
        $casts = $item->getCasts();
        
        $this->assertArrayHasKey('price', $casts);
        $this->assertArrayHasKey('quantity', $casts);
        $this->assertArrayHasKey('department_id', $casts);
        $this->assertEquals('decimal:2', $casts['price']);
        $this->assertEquals('integer', $casts['quantity']);
        $this->assertEquals('integer', $casts['department_id']);
    }

    public function test_item_uses_soft_deletes(): void
    {
        $item = Item::factory()->create();
        $itemId = $item->id;

        $item->delete();

        $this->assertSoftDeleted('items', ['id' => $itemId]);
        $this->assertNotNull($item->fresh()->deleted_at);
    }

    public function test_item_required_fields(): void
    {
        $this->expectException(\Illuminate\Database\QueryException::class);
        
        Item::create([
            'description' => 'Test description'
            // Missing required fields: name, price, quantity, department_id
        ]);
    }
}
