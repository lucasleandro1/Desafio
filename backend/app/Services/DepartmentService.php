<?php

namespace App\Services;

use App\Models\Department;
use App\Repositories\DepartmentRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

/**
 * Department Business Logic Service
 */
class DepartmentService
{
    public function __construct(
        private DepartmentRepositoryInterface $repository
    ) {}

    /**
     * Get all departments
     */
    public function getAllDepartments(): Collection
    {
        return $this->repository->all();
    }

    /**
     * Get paginated departments
     */
    public function getPaginatedDepartments(int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->paginate($perPage);
    }

    /**
     * Get department by ID
     */
    public function getDepartmentById(int $id): ?Department
    {
        return $this->repository->find($id);
    }

    /**
     * Get department with items
     */
    public function getDepartmentWithItems(int $id): ?Department
    {
        return $this->repository->withItems($id);
    }

    /**
     * Create new department
     */
    public function createDepartment(array $data): Department
    {
        // Business rule: Department name must be unique
        $existingDepartment = Department::where('name', $data['name'])->first();
        if ($existingDepartment) {
            throw ValidationException::withMessages([
                'name' => ['Um departamento com este nome já existe.']
            ]);
        }

        return $this->repository->create($data);
    }

    /**
     * Update department
     */
    public function updateDepartment(int $id, array $data): bool
    {
        $department = $this->repository->find($id);
        
        if (!$department) {
            throw ValidationException::withMessages([
                'id' => ['Departamento não encontrado.']
            ]);
        }

        // Business rule: Department name must be unique (except current)
        if (isset($data['name'])) {
            $existingDepartment = Department::where('name', $data['name'])
                ->where('id', '!=', $id)
                ->first();
                
            if ($existingDepartment) {
                throw ValidationException::withMessages([
                    'name' => ['Um departamento com este nome já existe.']
                ]);
            }
        }

        return $this->repository->update($id, $data);
    }

    /**
     * Delete department
     */
    public function deleteDepartment(int $id): bool
    {
        $department = $this->repository->find($id);
        
        if (!$department) {
            throw ValidationException::withMessages([
                'id' => ['Departamento não encontrado.']
            ]);
        }

        // Business rule: Check if department has items
        $itemsCount = $department->items()->count();
        if ($itemsCount > 0) {
            throw ValidationException::withMessages([
                'department' => ["Não é possível excluir o departamento pois ele possui {$itemsCount} item(ns) associado(s)."]
            ]);
        }

        return $this->repository->delete($id);
    }

    /**
     * Search departments
     */
    public function searchDepartments(string $search, int $perPage = 15): LengthAwarePaginator
    {
        return $this->repository->search($search, $perPage);
    }

    /**
     * Get department statistics
     */
    public function getDepartmentStatistics(int $id): array
    {
        $department = $this->repository->withItems($id);
        
        if (!$department) {
            throw ValidationException::withMessages([
                'id' => ['Departamento não encontrado.']
            ]);
        }

        $items = $department->items;
        
        return [
            'total_items' => $items->count(),
            'total_value' => $items->sum(fn($item) => $item->price * $item->quantity),
            'average_price' => $items->avg('price') ?? 0,
            'total_quantity' => $items->sum('quantity'),
            'low_stock_items' => $items->where('quantity', '<=', 10)->count(),
        ];
    }
}
