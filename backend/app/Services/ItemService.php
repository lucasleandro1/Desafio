<?php

namespace App\Services;

use App\Models\Item;
use App\Repositories\ItemRepositoryInterface;
use App\Repositories\DepartmentRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

/**
 * Item Business Logic Service
 */
class ItemService
{
    public function __construct(
        private ItemRepositoryInterface $itemRepository,
        private DepartmentRepositoryInterface $departmentRepository
    ) {}

    /**
     * Get all items
     */
    public function getAllItems(): Collection
    {
        return $this->itemRepository->all();
    }

    /**
     * Get paginated items
     */
    public function getPaginatedItems(int $perPage = 15): LengthAwarePaginator
    {
        return $this->itemRepository->paginate($perPage);
    }

    /**
     * Get item by ID
     */
    public function getItemById(int $id): ?Item
    {
        return $this->itemRepository->find($id);
    }

    /**
     * Create new item
     */
    public function createItem(array $data): Item
    {
        // Business rule: Validate department exists
        $department = $this->departmentRepository->find($data['department_id']);
        if (!$department) {
            throw ValidationException::withMessages([
                'department_id' => ['Departamento selecionado não existe.']
            ]);
        }

        // Business rule: Item code must be unique if provided
        if (isset($data['code']) && !empty($data['code'])) {
            $existingItem = $this->itemRepository->findByCode($data['code']);
            if ($existingItem) {
                throw ValidationException::withMessages([
                    'code' => ['Um item com este código já existe.']
                ]);
            }
        }

        // Business rule: Price must be positive
        if ($data['price'] <= 0) {
            throw ValidationException::withMessages([
                'price' => ['O preço deve ser maior que zero.']
            ]);
        }

        // Business rule: Quantity must be non-negative
        if ($data['quantity'] < 0) {
            throw ValidationException::withMessages([
                'quantity' => ['A quantidade não pode ser negativa.']
            ]);
        }

        return $this->itemRepository->create($data);
    }

    /**
     * Update item
     */
    public function updateItem(int $id, array $data): bool
    {
        $item = $this->itemRepository->find($id);
        
        if (!$item) {
            throw ValidationException::withMessages([
                'id' => ['Item não encontrado.']
            ]);
        }

        // Business rule: Validate department exists if changing
        if (isset($data['department_id'])) {
            $department = $this->departmentRepository->find($data['department_id']);
            if (!$department) {
                throw ValidationException::withMessages([
                    'department_id' => ['Departamento selecionado não existe.']
                ]);
            }
        }

        // Business rule: Item code must be unique if provided (except current)
        if (isset($data['code']) && !empty($data['code'])) {
            $existingItem = Item::where('code', $data['code'])
                ->where('id', '!=', $id)
                ->first();
                
            if ($existingItem) {
                throw ValidationException::withMessages([
                    'code' => ['Um item com este código já existe.']
                ]);
            }
        }

        // Business rule: Price must be positive
        if (isset($data['price']) && $data['price'] <= 0) {
            throw ValidationException::withMessages([
                'price' => ['O preço deve ser maior que zero.']
            ]);
        }

        // Business rule: Quantity must be non-negative
        if (isset($data['quantity']) && $data['quantity'] < 0) {
            throw ValidationException::withMessages([
                'quantity' => ['A quantidade não pode ser negativa.']
            ]);
        }

        return $this->itemRepository->update($id, $data);
    }

    /**
     * Delete item
     */
    public function deleteItem(int $id): bool
    {
        $item = $this->itemRepository->find($id);
        
        if (!$item) {
            throw ValidationException::withMessages([
                'id' => ['Item não encontrado.']
            ]);
        }

        return $this->itemRepository->delete($id);
    }

    /**
     * Search items
     */
    public function searchItems(string $search, int $perPage = 15): LengthAwarePaginator
    {
        return $this->itemRepository->search($search, $perPage);
    }

    /**
     * Get items by department
     */
    public function getItemsByDepartment(int $departmentId, int $perPage = 15): LengthAwarePaginator
    {
        // Validate department exists
        $department = $this->departmentRepository->find($departmentId);
        if (!$department) {
            throw ValidationException::withMessages([
                'department_id' => ['Departamento não encontrado.']
            ]);
        }

        return $this->itemRepository->findByDepartment($departmentId, $perPage);
    }

    /**
     * Get items with low stock
     */
    public function getLowStockItems(int $threshold = 10): Collection
    {
        return $this->itemRepository->lowStock($threshold);
    }

    /**
     * Update item stock
     */
    public function updateStock(int $id, int $quantity, string $operation = 'set'): bool
    {
        $item = $this->itemRepository->find($id);
        
        if (!$item) {
            throw ValidationException::withMessages([
                'id' => ['Item não encontrado.']
            ]);
        }

        $newQuantity = match($operation) {
            'add' => $item->quantity + $quantity,
            'subtract' => $item->quantity - $quantity,
            'set' => $quantity,
            default => throw ValidationException::withMessages([
                'operation' => ['Operação inválida. Use: set, add ou subtract.']
            ])
        };

        if ($newQuantity < 0) {
            throw ValidationException::withMessages([
                'quantity' => ['A quantidade resultante não pode ser negativa.']
            ]);
        }

        return $this->itemRepository->update($id, ['quantity' => $newQuantity]);
    }
}
