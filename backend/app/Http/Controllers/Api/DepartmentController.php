<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Http\Resources\DepartmentResource;
use App\Services\DepartmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\ValidationException;

/**
 * Department API Controller
 * 
 * @group Departments
 * 
 * APIs for managing departments
 */
class DepartmentController extends Controller
{
    public function __construct(
        private DepartmentService $departmentService
    ) {}

    /**
     * Display a listing of departments.
     * 
     * @queryParam search string Search departments by name or description.
     * @queryParam per_page integer Number of items per page (default: 15).
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = $request->get('per_page', 15);
        $search = $request->get('search');

        if ($search) {
            $departments = $this->departmentService->searchDepartments($search, $perPage);
        } else {
            $departments = $this->departmentService->getPaginatedDepartments($perPage);
        }

        return DepartmentResource::collection($departments)
            ->additional([
                'meta' => [
                    'search' => $search,
                    'per_page' => $perPage,
                ]
            ]);
    }

    /**
     * Store a newly created department.
     */
    public function store(StoreDepartmentRequest $request): JsonResponse
    {
        try {
            $department = $this->departmentService->createDepartment($request->validated());

            return response()->json([
                'message' => 'Departamento criado com sucesso.',
                'data' => new DepartmentResource($department)
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação.',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Display the specified department.
     */
    public function show(int $id): JsonResponse
    {
        $department = $this->departmentService->getDepartmentById($id);

        if (!$department) {
            return response()->json([
                'message' => 'Departamento não encontrado.'
            ], 404);
        }

        return response()->json([
            'data' => new DepartmentResource($department)
        ]);
    }

    /**
     * Update the specified department.
     */
    public function update(UpdateDepartmentRequest $request, int $id): JsonResponse
    {
        try {
            $updated = $this->departmentService->updateDepartment($id, $request->validated());

            if (!$updated) {
                return response()->json([
                    'message' => 'Erro ao atualizar departamento.'
                ], 500);
            }

            $department = $this->departmentService->getDepartmentById($id);

            return response()->json([
                'message' => 'Departamento atualizado com sucesso.',
                'data' => new DepartmentResource($department)
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Erro de validação.',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Remove the specified department.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $deleted = $this->departmentService->deleteDepartment($id);

            if (!$deleted) {
                return response()->json([
                    'message' => 'Erro ao excluir departamento.'
                ], 500);
            }

            return response()->json([
                'message' => 'Departamento excluído com sucesso.'
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Não foi possível excluir o departamento.',
                'errors' => $e->errors()
            ], 422);
        }
    }

    /**
     * Get department with items.
     */
    public function withItems(int $id): JsonResponse
    {
        $department = $this->departmentService->getDepartmentWithItems($id);

        if (!$department) {
            return response()->json([
                'message' => 'Departamento não encontrado.'
            ], 404);
        }

        return response()->json([
            'data' => new DepartmentResource($department)
        ]);
    }

    /**
     * Get department statistics.
     */
    public function statistics(int $id): JsonResponse
    {
        try {
            $statistics = $this->departmentService->getDepartmentStatistics($id);

            return response()->json([
                'data' => $statistics
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Departamento não encontrado.',
                'errors' => $e->errors()
            ], 404);
        }
    }

    /**
     * Get all departments for select options.
     */
    public function options(): JsonResponse
    {
        $departments = $this->departmentService->getAllDepartments();

        return response()->json([
            'data' => $departments->map(function ($department) {
                return [
                    'value' => $department->id,
                    'label' => $department->name,
                    'description' => $department->description
                ];
            })
        ]);
    }
}
