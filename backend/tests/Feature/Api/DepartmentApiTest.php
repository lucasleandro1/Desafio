<?php

namespace Tests\Feature\Api;

use App\Models\Department;
use App\Models\Item;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepartmentApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Bind repository interface to implementation for tests
        $this->app->bind(
            \App\Repositories\DepartmentRepositoryInterface::class,
            \App\Repositories\DepartmentRepository::class
        );
    }

    public function test_can_list_departments(): void
    {
        Department::factory(3)->create();

        $response = $this->getJson('/api/departments');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'name',
                            'description',
                            'items_count',
                            'created_at',
                            'updated_at',
                            'links'
                        ]
                    ],
                    'links',
                    'meta'
                ]);
    }

    public function test_can_create_department(): void
    {
        $departmentData = [
            'name' => 'Tecnologia',
            'description' => 'Departamento de TI'
        ];

        $response = $this->postJson('/api/departments', $departmentData);

        $response->assertStatus(201)
                ->assertJson([
                    'message' => 'Departamento criado com sucesso.',
                    'data' => [
                        'name' => 'Tecnologia',
                        'description' => 'Departamento de TI'
                    ]
                ]);

        $this->assertDatabaseHas('departments', $departmentData);
    }

    public function test_cannot_create_department_with_duplicate_name(): void
    {
        Department::factory()->create(['name' => 'Tecnologia']);

        $response = $this->postJson('/api/departments', [
            'name' => 'Tecnologia',
            'description' => 'Outro departamento'
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['name']);
    }

    public function test_cannot_create_department_without_name(): void
    {
        $response = $this->postJson('/api/departments', [
            'description' => 'Departamento sem nome'
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['name']);
    }

    public function test_can_show_department(): void
    {
        $department = Department::factory()->create();

        $response = $this->getJson("/api/departments/{$department->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'data' => [
                        'id' => $department->id,
                        'name' => $department->name,
                        'description' => $department->description
                    ]
                ]);
    }

    public function test_returns_404_for_nonexistent_department(): void
    {
        $response = $this->getJson('/api/departments/999');

        $response->assertStatus(404)
                ->assertJson([
                    'message' => 'Departamento não encontrado.'
                ]);
    }

    public function test_can_update_department(): void
    {
        $department = Department::factory()->create();
        $updateData = [
            'name' => 'Nome Atualizado',
            'description' => 'Descrição atualizada'
        ];

        $response = $this->putJson("/api/departments/{$department->id}", $updateData);

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Departamento atualizado com sucesso.',
                    'data' => [
                        'name' => 'Nome Atualizado',
                        'description' => 'Descrição atualizada'
                    ]
                ]);

        $this->assertDatabaseHas('departments', array_merge(['id' => $department->id], $updateData));
    }

    public function test_can_delete_department_without_items(): void
    {
        $department = Department::factory()->create();

        $response = $this->deleteJson("/api/departments/{$department->id}");

        $response->assertStatus(200)
                ->assertJson([
                    'message' => 'Departamento excluído com sucesso.'
                ]);

        $this->assertSoftDeleted('departments', ['id' => $department->id]);
    }

    public function test_cannot_delete_department_with_items(): void
    {
        $department = Department::factory()->create();
        Item::factory(2)->create(['department_id' => $department->id]);

        $response = $this->deleteJson("/api/departments/{$department->id}");

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'message',
                    'errors'
                ]);

        $this->assertDatabaseHas('departments', ['id' => $department->id, 'deleted_at' => null]);
    }

    public function test_can_search_departments(): void
    {
        Department::factory()->create(['name' => 'Tecnologia']);
        Department::factory()->create(['name' => 'Recursos Humanos']);
        Department::factory()->create(['name' => 'Financeiro']);

        $response = $this->getJson('/api/departments?search=Tecno');

        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertCount(1, $data);
        $this->assertEquals('Tecnologia', $data[0]['name']);
    }

    public function test_can_get_department_with_items(): void
    {
        $department = Department::factory()->create();
        Item::factory(3)->create(['department_id' => $department->id]);

        $response = $this->getJson("/api/departments/{$department->id}/items");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'id',
                        'name',
                        'description',
                        'items' => [
                            '*' => [
                                'id',
                                'name',
                                'description',
                                'price',
                                'quantity',
                                'code',
                                'department_id'
                            ]
                        ]
                    ]
                ]);

        $data = $response->json('data');
        $this->assertCount(3, $data['items']);
    }

    public function test_can_get_department_statistics(): void
    {
        $department = Department::factory()->create();
        Item::factory()->create([
            'department_id' => $department->id,
            'price' => 100.00,
            'quantity' => 5
        ]);
        Item::factory()->create([
            'department_id' => $department->id,
            'price' => 200.00,
            'quantity' => 3
        ]);

        $response = $this->getJson("/api/departments/{$department->id}/statistics");

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        'total_items',
                        'total_value',
                        'average_price',
                        'total_quantity',
                        'low_stock_items'
                    ]
                ]);

        $data = $response->json('data');
        $this->assertEquals(2, $data['total_items']);
        $this->assertEquals(1100.00, $data['total_value']); // (100*5) + (200*3)
        $this->assertEquals(8, $data['total_quantity']); // 5+3
    }

    public function test_can_get_department_options(): void
    {
        Department::factory(3)->create();

        $response = $this->getJson('/api/departments-options');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'value',
                            'label',
                            'description'
                        ]
                    ]
                ]);

        $this->assertCount(3, $response->json('data'));
    }

    public function test_api_has_proper_error_handling(): void
    {
        // Test validation error response structure
        $response = $this->postJson('/api/departments', []);

        $response->assertStatus(422)
                ->assertJsonStructure([
                    'message',
                    'errors' => [
                        'name'
                    ]
                ]);
    }

    public function test_departments_are_paginated(): void
    {
        Department::factory(25)->create();

        $response = $this->getJson('/api/departments?per_page=10');

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'data',
                    'links' => [
                        'first',
                        'last',
                        'prev',
                        'next'
                    ],
                    'meta' => [
                        'current_page',
                        'from',
                        'last_page',
                        'per_page',
                        'to',
                        'total'
                    ]
                ]);

        $this->assertCount(10, $response->json('data'));
        $this->assertEquals(25, $response->json('meta.total'));
    }
}
