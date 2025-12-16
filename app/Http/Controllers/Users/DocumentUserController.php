<?php
declare(strict_types=1);

namespace App\Http\Controllers\Users;

use App\Dto\BaseTableDto;
use App\Dto\Users\FileStoreDto;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\Users\DocumentUserRequest;

use App\Dto\Users\DocumentUserDto;

use App\Http\Requests\Users\StoreFileDocumentRequest;
use App\Models\User;
use App\Services\Users\DocumentUserService;
use App\Repositories\Users\DocumentUserRepositoryInterface;

use App\Models\Users\DocumentUser;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class DocumentUserController extends Controller
{
    public function __construct(
        protected DocumentUserService $service,
        protected DocumentUserRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function lists(User $user): JsonResponse
    {
        return response()->json($this->service->lists($user));
    }
    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(User $user, DocumentUserRequest $request): JsonResponse
    {
        return response()->json($this->service->store($user, DocumentUserDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(User $user, DocumentUser $documentUser, DocumentUserRequest $request): JsonResponse
    {
        return response()->json($this->service->update($user, $documentUser, DocumentUserDto::from($request->validated())));
    }

    public function destroy(User $user, DocumentUser $documentUser): void
    {
        $this->service->destroy($user, $documentUser);
    }

    public function storeFile(User $user, StoreFileDocumentRequest $request): JsonResponse
    {
        return response()->json($this->service->storeFile($user, FileStoreDto::from($request->validated())));
    }

    public function deleteFile(User $user, DocumentUser $documentUser, int $id): void
    {
        $this->service->deleteFile($user, $documentUser, $id);
    }
}
