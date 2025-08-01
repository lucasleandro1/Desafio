<?php

namespace Tests\Unit\Models;

use App\Models\Department;
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_department_can_be_created(): void
    {
        $departmentData = [
            'name' => 'Tecnologia',
            'description' => 'Departamento de TI'
        ];

        $department = Department::create($departmentData);

        $this->assertInstanceOf(Department::class, $department);
        $this->assertEquals('Tecnologia', $department->name);
        $this->assertEquals('Departamento de TI', $department->description);
        $this->assertDatabaseHas('departments', $departmentData);
    }

    public function test_department_has_items_relationship(): void
    {
        $department = Department::factory()->create();
        $items = Item::factory(3)->create(['department_id' => $department->id]);

        $this->assertInstanceOf('Illuminate\Database\Eloquent\Collection', $department->items);
        $this->assertCount(3, $department->items);
        
        foreach ($department->items as $item) {
            $this->assertInstanceOf(Item::class, $item);
            $this->assertEquals($department->id, $item->department_id);
        }
    }

    public function test_department_has_active_items_relationship(): void
    {
        $department = Department::factory()->create();
        $activeItems = Item::factory(2)->create(['department_id' => $department->id]);
        $deletedItem = Item::factory()->create(['department_id' => $department->id]);
        $deletedItem->delete(); // Soft delete

        $activeItemsFromDb = $department->activeItems;
        
        $this->assertCount(2, $activeItemsFromDb);
        $this->assertNotContains($deletedItem->id, $activeItemsFromDb->pluck('id'));
    }

    public function test_department_search_scope(): void
    {
        Department::factory()->create(['name' => 'Tecnologia', 'description' => 'TI']);
        Department::factory()->create(['name' => 'Recursos Humanos', 'description' => 'RH']);
        Department::factory()->create(['name' => 'Financeiro', 'description' => 'Contabilidade']);

        $results = Department::search('tecno')->get();
        $this->assertCount(1, $results);
        $this->assertEquals('Tecnologia', $results->first()->name);

        $results = Department::search('RH')->get();
        $this->assertCount(1, $results);
        $this->assertEquals('Recursos Humanos', $results->first()->name);
    }

    public function test_department_fillable_attributes(): void
    {
        $department = new Department();
        $expected = ['name', 'description'];
        
        $this->assertEquals($expected, $department->getFillable());
    }

    public function test_department_casts(): void
    {
        $department = new Department();
        $casts = $department->getCasts();
        
        $this->assertArrayHasKey('created_at', $casts);
        $this->assertArrayHasKey('updated_at', $casts);
        $this->assertArrayHasKey('deleted_at', $casts);
        $this->assertEquals('datetime', $casts['created_at']);
        $this->assertEquals('datetime', $casts['updated_at']);
        $this->assertEquals('datetime', $casts['deleted_at']);
    }

    public function test_department_uses_soft_deletes(): void
    {
        $department = Department::factory()->create();
        $departmentId = $department->id;

        $department->delete();

        $this->assertSoftDeleted('departments', ['id' => $departmentId]);
        $this->assertNotNull($department->fresh()->deleted_at);
    }

    public function test_department_name_is_required(): void
    {
        $this->expectException(\Illuminate\Database\QueryException::class);
        
        Department::create([
            'description' => 'Test description'
        ]);
    }
}
