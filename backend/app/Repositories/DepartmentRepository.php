<?php

namespace App\Repositories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Department Repository Interface
 */
interface DepartmentRepositoryInterface
{
    public function all(): Collection;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function find(int $id): ?Department;
    public function create(array $data): Department;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function search(string $search, int $perPage = 15): LengthAwarePaginator;
    public function withItems(int $id): ?Department;
}

/**
 * Department Repository Implementation
 */
class DepartmentRepository implements DepartmentRepositoryInterface
{
    public function __construct(
        private Department $model
    ) {}

    /**
     * Get all departments
     */
    public function all(): Collection
    {
        return $this->model->orderBy('name')->get();
    }

    /**
     * Get paginated departments
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->withCount('items')
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * Find department by ID
     */
    public function find(int $id): ?Department
    {
        return $this->model->find($id);
    }

    /**
     * Create new department
     */
    public function create(array $data): Department
    {
        return $this->model->create($data);
    }

    /**
     * Update department
     */
    public function update(int $id, array $data): bool
    {
        return $this->model->where('id', $id)->update($data);
    }

    /**
     * Delete department
     */
    public function delete(int $id): bool
    {
        $department = $this->find($id);
        
        if (!$department) {
            return false;
        }

        // Soft delete related items first
        $department->items()->delete();
        
        return $department->delete();
    }

    /**
     * Search departments
     */
    public function search(string $search, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->search($search)
            ->withCount('items')
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * Get department with items
     */
    public function withItems(int $id): ?Department
    {
        return $this->model->with(['items' => function($query) {
            $query->orderBy('name');
        }])->find($id);
    }
}
