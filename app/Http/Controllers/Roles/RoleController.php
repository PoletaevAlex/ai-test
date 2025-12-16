<?php

namespace App\Http\Controllers\Roles;

use App\Dto\BaseSearchDto;
use App\Dto\BaseTableDto;
use App\Dto\Roles\RoleStoreDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\Roles\RoleRequest;
use App\Repositories\Roles\RoleRepositoryInterface;
use Illuminate\Http\JsonResponse;
use App\Services\Role\RoleService;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct(
        protected RoleRepositoryInterface $roleRepository,
        protected RoleService $service
    )
    {}

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->roleRepository->search(BaseSearchDto::from($request->validated())));
    }

    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('roles_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function create(): JsonResponse
    {
        $this->authorize('roles_create');
        return response()->json($this->service->create());
    }

    public function store(RoleRequest $request): void
    {
        $this->authorize('roles_create');
        $this->service->store(RoleStoreDto::from($request->validated()));
    }

    public function edit(Role $role): JsonResponse
    {
        $this->authorize('roles_update');
        return response()->json($this->service->edit($role));
    }

    public function update(Role $role, RoleRequest $request): void
    {
        $this->authorize('roles_update');
        $this->service->update($role, RoleStoreDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(Role $role): void
    {
        $this->authorize('roles_destroy');
        $this->service->destroy($role);
    }
}
