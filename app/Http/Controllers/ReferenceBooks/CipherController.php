<?php
declare(strict_types=1);

namespace App\Http\Controllers\ReferenceBooks;

use App\Dto\BaseTableDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\ReferenceBooks\CipherRequest;

use App\Dto\BaseSearchDto;
use App\Dto\ReferenceBooks\CipherDto;

use App\Services\ReferenceBooks\CipherService;
use App\Repositories\ReferenceBooks\CipherRepositoryInterface;

use App\Models\ReferenceBooks\Cipher;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class CipherController extends Controller
{
    public function __construct(
        protected CipherService $service,
        protected CipherRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('ciphers_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(CipherRequest $request): void
    {
        $this->authorize('ciphers_create');
        $this->repository->store(CipherDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(Cipher $cipher, CipherRequest $request): void
    {
        $this->authorize('ciphers_update');
        $this->repository->update($cipher, CipherDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(Cipher $cipher): void
    {
        $this->authorize('ciphers_destroy');
        $this->service->destroy($cipher);
    }
}
