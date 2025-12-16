<?php

declare(strict_types=1);

namespace App\Http\Controllers\Users;

use App\Dto\BaseSearchDto;
use App\Dto\BaseTableDto;
use App\Dto\Users\UserStoreDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\Users\UserStoreRequest;
use App\Http\Resources\Users\UserCurrentResource;
use App\Models\User;
use App\Repositories\Users\UserRepositoryInterface;
use App\Services\Users\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        protected UserService $service,
        protected UserRepositoryInterface $userRepository
    )
    {}

    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('users_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->userRepository->search(BaseSearchDto::from($request->validated())));
    }

    public function user(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user() !== null ? UserCurrentResource::make($request->user()->load('roles')) : null
        ]);
    }

    public function edit(User $user): JsonResponse
    {
        $this->authorize('users_update');
        return response()->json($this->service->edit($user));
    }

    public function store(UserStoreRequest $request): JsonResponse
    {
        $this->authorize('users_create');
        return response()->json($this->service->store(UserStoreDto::from($request->validated())));
    }

    public function update(User $user, UserStoreRequest $request): void
    {
        $this->authorize('users_update');
        $this->service->update($user, UserStoreDto::from($request->validated()));
    }


    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(User $user): void
    {
        $this->authorize('users_destroy');
        $this->service->destroy($user);
    }
}
