<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Http\Resources\ItemResource;
use App\Services\ItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\ValidationException;

/**
 * Item API Controller
 * 
 * @group Items
 * 
 * APIs for managing items
 */
class ItemController extends Controller
{
    public function __construct(
        private ItemService $itemService
    ) {}

    /**
     * Display a listing of items.
     * 
     * @queryParam search string Search items by name, description or code.
     * @queryParam department_id integer Filter items by department.
     * @queryParam per_page integer Number of items per page (default: 15).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = $request->get('per_page', 15);
        $search = $request->get('search');
        $departmentId = $request->get('department_id');

        try {
            if ($departmentId) {
                $items = $this->itemService->getItemsByDepartment($departmentId, $perPage);
            } elseif ($search) {
                $items = $this->itemService->searchItems($search, $perPage);
            } else {
                $items = $this->itemService->getPaginatedItems($perPage);
            }

            return ItemResource::collection($items)
                ->additional([
                    'meta' => [
                        'search' => $search,
                        'department_id' => $departmentId,
                        'per_page' => $perPage,
                    ]
                ]);
        } catch (ValidationException $e) {
            return ItemResource::collection(collect())
                ->additional([
                    'message' => 'Erro de validação.',
                    'errors' => $e->errors()
                ]);
        }
    }

    /**
     * Store a newly created item.
     */
    public function store(StoreItemRequest $request): JsonResponse
    {
        try {
            $item = $this->itemService->createItem($request->validated());

            return response()->json([
                'message' => 'Item criado com sucesso.',
                'data' => new ItemResource($item->load('department'))
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação.',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Display the specified item.
     */
    public function show(int $id): JsonResponse
    {
        $item = $this->itemService->getItemById($id);

        if (!$item) {
            return response()->json([
                'message' => 'Item não encontrado.'
            ], 404);
        }

        return response()->json([
            'data' => new ItemResource($item)
        ]);
    }

    /**
     * Update the specified item.
     */
    public function update(UpdateItemRequest $request, int $id): JsonResponse
    {
        try {
            $updated = $this->itemService->updateItem($id, $request->validated());

            if (!$updated) {
                return response()->json([
                    'message' => 'Erro ao atualizar item.'
                ], 500);
            }

            $item = $this->itemService->getItemById($id);

            return response()->json([
                'message' => 'Item atualizado com sucesso.',
                'data' => new ItemResource($item)
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação.',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Remove the specified item.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $deleted = $this->itemService->deleteItem($id);

            if (!$deleted) {
                return response()->json([
                    'message' => 'Erro ao excluir item.'
                ], 500);
            }

            return response()->json([
                'message' => 'Item excluído com sucesso.'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Não foi possível excluir o item.',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Get items with low stock.
     */
    public function lowStock(Request $request): JsonResponse
    {
        $threshold = $request->get('threshold', 10);
        $items = $this->itemService->getLowStockItems($threshold);

        return response()->json([
            'data' => ItemResource::collection($items),
            'meta' => [
                'threshold' => $threshold,
                'count' => $items->count()
            ]
        ]);
    }

    /**
     * Update item stock.
     */
    public function updateStock(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
            'operation' => 'required|string|in:set,add,subtract'
        ], [
            'quantity.required' => 'A quantidade é obrigatória.',
            'quantity.integer' => 'A quantidade deve ser um número inteiro.',
            'quantity.min' => 'A quantidade não pode ser negativa.',
            'operation.required' => 'A operação é obrigatória.',
            'operation.in' => 'Operação inválida. Use: set, add ou subtract.'
        ]);

        try {
            $updated = $this->itemService->updateStock(
                $id, 
                $request->get('quantity'), 
                $request->get('operation')
            );

            if (!$updated) {
                return response()->json([
                    'message' => 'Erro ao atualizar estoque.'
                ], 500);
            }

            $item = $this->itemService->getItemById($id);

            return response()->json([
                'message' => 'Estoque atualizado com sucesso.',
                'data' => new ItemResource($item)
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação.',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Get items by department.
     */
    public function byDepartment(int $departmentId, Request $request): AnonymousResourceCollection
    {
        $perPage = $request->get('per_page', 15);

        try {
            $items = $this->itemService->getItemsByDepartment($departmentId, $perPage);

            return ItemResource::collection($items);
        } catch (ValidationException $e) {
            return ItemResource::collection(collect())
                ->additional([
                    'message' => 'Departamento não encontrado.',
                    'errors' => $e->errors()
                ]);
        }
    }
}
