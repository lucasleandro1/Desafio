<?php

namespace Tests\Unit\Services;

use App\Models\Department;
use App\Repositories\DepartmentRepositoryInterface;
use App\Services\DepartmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Mockery;
use Tests\TestCase;

class DepartmentServiceTest extends TestCase
{
    use RefreshDatabase;

    private DepartmentService $service;
    private $repositoryMock;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->repositoryMock = Mockery::mock(DepartmentRepositoryInterface::class);
        $this->service = new DepartmentService($this->repositoryMock);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_get_all_departments(): void
    {
        $departments = collect([
            Department::factory()->make(['name' => 'TI']),
            Department::factory()->make(['name' => 'RH'])
        ]);

        $this->repositoryMock
            ->shouldReceive('all')
            ->once()
            ->andReturn($departments);

        $result = $this->service->getAllDepartments();

        $this->assertCount(2, $result);
        $this->assertEquals('TI', $result->first()->name);
    }

    public function test_create_department_with_valid_data(): void
    {
        $data = ['name' => 'Tecnologia', 'description' => 'Departamento de TI'];
        $department = Department::factory()->make($data);

        // Mock repository to return null for existing department check
        $this->repositoryMock
            ->shouldReceive('create')
            ->once()
            ->with($data)
            ->andReturn($department);

        $result = $this->service->createDepartment($data);

        $this->assertInstanceOf(Department::class, $result);
        $this->assertEquals('Tecnologia', $result->name);
    }

    public function test_create_department_throws_exception_for_duplicate_name(): void
    {
        // Create existing department in database
        Department::factory()->create(['name' => 'Tecnologia']);

        $data = ['name' => 'Tecnologia', 'description' => 'Outro departamento'];

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Um departamento com este nome já existe.');

        $this->service->createDepartment($data);
    }

    public function test_update_department_with_valid_data(): void
    {
        $department = Department::factory()->make(['id' => 1, 'name' => 'Tecnologia']);
        $updateData = ['name' => 'TI Atualizado'];

        $this->repositoryMock
            ->shouldReceive('find')
            ->once()
            ->with(1)
            ->andReturn($department);

        $this->repositoryMock
            ->shouldReceive('update')
            ->once()
            ->with(1, $updateData)
            ->andReturn(true);

        $result = $this->service->updateDepartment(1, $updateData);

        $this->assertTrue($result);
    }

    public function test_update_department_throws_exception_for_nonexistent_department(): void
    {
        $this->repositoryMock
            ->shouldReceive('find')
            ->once()
            ->with(999)
            ->andReturn(null);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Departamento não encontrado.');

        $this->service->updateDepartment(999, ['name' => 'Test']);
    }

    public function test_update_department_throws_exception_for_duplicate_name(): void
    {
        $existingDepartment = Department::factory()->create(['name' => 'Tecnologia']);
        $anotherDepartment = Department::factory()->create(['name' => 'RH']);

        $this->repositoryMock
            ->shouldReceive('find')
            ->once()
            ->with($anotherDepartment->id)
            ->andReturn($anotherDepartment);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Um departamento com este nome já existe.');

        $this->service->updateDepartment($anotherDepartment->id, ['name' => 'Tecnologia']);
    }

    public function test_delete_department_with_items_throws_exception(): void
    {
        $department = Department::factory()->create();
        $department->setRelation('items', collect([
            (object)['id' => 1], 
            (object)['id' => 2]
        ]));

        $this->repositoryMock
            ->shouldReceive('find')
            ->once()
            ->with($department->id)
            ->andReturn($department);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Não é possível excluir o departamento pois ele possui 2 item(ns) associado(s).');

        $this->service->deleteDepartment($department->id);
    }

    public function test_delete_department_without_items_succeeds(): void
    {
        $department = Department::factory()->make(['id' => 1]);
        $department->setRelation('items', collect([]));

        $this->repositoryMock
            ->shouldReceive('find')
            ->once()
            ->with(1)
            ->andReturn($department);

        $this->repositoryMock
            ->shouldReceive('delete')
            ->once()
            ->with(1)
            ->andReturn(true);

        $result = $this->service->deleteDepartment(1);

        $this->assertTrue($result);
    }

    public function test_get_department_statistics(): void
    {
        $department = Department::factory()->make(['id' => 1]);
        
        // Mock items collection
        $items = collect([
            (object)['price' => 100.00, 'quantity' => 5],
            (object)['price' => 200.00, 'quantity' => 3],
            (object)['price' => 50.00, 'quantity' => 8] // Low stock item
        ]);
        
        $department->setRelation('items', $items);

        $this->repositoryMock
            ->shouldReceive('withItems')
            ->once()
            ->with(1)
            ->andReturn($department);

        $result = $this->service->getDepartmentStatistics(1);

        $this->assertEquals(3, $result['total_items']);
        $this->assertEquals(1500.00, $result['total_value']); // (100*5) + (200*3) + (50*8)
        $this->assertEquals(116.67, round($result['average_price'], 2)); // (100+200+50)/3
        $this->assertEquals(16, $result['total_quantity']); // 5+3+8
        $this->assertEquals(1, $result['low_stock_items']); // quantity <= 10
    }

    public function test_search_departments(): void
    {
        $searchResults = collect([
            Department::factory()->make(['name' => 'Tecnologia'])
        ]);

        $this->repositoryMock
            ->shouldReceive('search')
            ->once()
            ->with('tecno', 15)
            ->andReturn($searchResults);

        $result = $this->service->searchDepartments('tecno');

        $this->assertCount(1, $result);
        $this->assertEquals('Tecnologia', $result->first()->name);
    }
}
