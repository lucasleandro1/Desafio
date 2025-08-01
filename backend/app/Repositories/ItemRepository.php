<?php

namespace App\Repositories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Item Repository Interface
 */
interface ItemRepositoryInterface
{
    public function all(): Collection;
    public function paginate(int $perPage = 15): LengthAwarePaginator;
    public function find(int $id): ?Item;
    public function create(array $data): Item;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
    public function search(string $search, int $perPage = 15): LengthAwarePaginator;
    public function findByDepartment(int $departmentId, int $perPage = 15): LengthAwarePaginator;
    public function findByCode(string $code): ?Item;
    public function lowStock(int $threshold = 10): Collection;
}

/**
 * Item Repository Implementation
 */
class ItemRepository implements ItemRepositoryInterface
{
    public function __construct(
        private Item $model
    ) {}

    /**
     * Get all items
     */
    public function all(): Collection
    {
        return $this->model->with('department')->orderBy('name')->get();
    }

    /**
     * Get paginated items
     */
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->with('department')
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * Find item by ID
     */
    public function find(int $id): ?Item
    {
        return $this->model->with('department')->find($id);
    }

    /**
     * Create new item
     */
    public function create(array $data): Item
    {
        return $this->model->create($data);
    }

    /**
     * Update item
     */
    public function update(int $id, array $data): bool
    {
        return $this->model->where('id', $id)->update($data);
    }

    /**
     * Delete item
     */
    public function delete(int $id): bool
    {
        $item = $this->find($id);
        
        if (!$item) {
            return false;
        }

        return $item->delete();
    }

    /**
     * Search items
     */
    public function search(string $search, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->search($search)
            ->with('department')
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * Find items by department
     */
    public function findByDepartment(int $departmentId, int $perPage = 15): LengthAwarePaginator
    {
        return $this->model
            ->byDepartment($departmentId)
            ->with('department')
            ->orderBy('name')
            ->paginate($perPage);
    }

    /**
     * Find item by code
     */
    public function findByCode(string $code): ?Item
    {
        return $this->model->where('code', $code)->first();
    }

    /**
     * Get items with low stock
     */
    public function lowStock(int $threshold = 10): Collection
    {
        return $this->model
            ->lowStock($threshold)
            ->with('department')
            ->orderBy('quantity')
            ->get();
    }
}
