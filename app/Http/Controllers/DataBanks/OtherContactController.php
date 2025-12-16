<?php
declare(strict_types=1);

namespace App\Http\Controllers\DataBanks;

use App\Dto\BaseTableDto;
use App\Dto\ImportFileDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\DataBanks\OtherContactRequest;

use App\Dto\BaseSearchDto;
use App\Dto\DataBanks\OtherContactDto;

use App\Http\Requests\ImportRequest;
use App\Services\DataBanks\OtherContactService;
use App\Repositories\DataBanks\OtherContactRepositoryInterface;

use App\Models\DataBanks\OtherContact;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class OtherContactController extends Controller
{
    public function __construct(
        protected OtherContactService $service,
        protected OtherContactRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(BaseTableRequest $request): JsonResponse
    {
        $this->authorize('otherContacts_read');
        return $this->service->datatable(BaseTableDto::from($request))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(OtherContactRequest $request): void
    {
        $this->authorize('otherContacts_create');
        $this->service->store(OtherContactDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(OtherContact $otherContact, OtherContactRequest $request): void
    {
        $this->authorize('otherContacts_update');
        $this->service->update($otherContact, OtherContactDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(OtherContact $otherContact): void
    {
        $this->authorize('otherContacts_destroy');
        $this->service->destroy($otherContact);
    }

    public function import(ImportRequest $request): void
    {
        $this->service->import(ImportFileDto::from($request));
    }
}
