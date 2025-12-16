<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Design;

use App\Dto\Objects\Design\UpdateFromTableDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\Objects\Design\DocumentDknTableRequest;
use App\Http\Requests\Objects\Design\DocumentDknRequest;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Design\DocumentDknTableDto;
use App\Dto\Objects\Design\DocumentDknDto;

use App\Http\Requests\Objects\Design\UpdateFromTableRequest;
use App\Models\Objects\ObjectModel;
use App\Services\Objects\Design\DocumentDknService;
use App\Repositories\Objects\Design\DocumentDknRepositoryInterface;

use App\Models\Objects\Design\DocumentDkn;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class DocumentDknController extends Controller
{
    public function __construct(
        protected DocumentDknService $service,
        protected DocumentDknRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(ObjectModel $objectModel, string $draft, DocumentDknTableRequest $request): JsonResponse
    {
        $this->authorize('documentDkn_read');
        return $this->service->datatable(DocumentDknTableDto::from($request), $objectModel, $draft)->toJson();
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectModel $objectModel, DocumentDknRequest $request): void
    {
        $this->authorize('documentDkn_create');
        $this->service->store(DocumentDknDto::from($request->validated()), $objectModel);
    }

    public function updateFromTable(ObjectModel $objectModel, DocumentDkn $documentDkn, UpdateFromTableRequest $request): void
    {
        $this->authorize('documentDkn_update');
        $this->service->updateFromTable($documentDkn, UpdateFromTableDto::from($request->validated()));
    }

    public function move(ObjectModel $objectModel, DocumentDkn $documentDkn): void
    {
        $this->authorize('documentDkn_update');
        $this->service->move($documentDkn);
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(ObjectModel $objectModel, DocumentDkn $documentDkn, DocumentDknRequest $request): void
    {
        $this->authorize('documentDkn_update');
        $this->service->update($documentDkn, DocumentDknDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel, DocumentDkn $documentDkn): void
    {
        $this->authorize('documentDkn_destroy');
        $this->service->destroy($documentDkn);
    }
}
