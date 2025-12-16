<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Information;

use App\Dto\BaseTableDto;
use App\Dto\DataBanks\FileStoreDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\BaseTableRequest;
use App\Http\Requests\DataBanks\FileRequest;
use App\Http\Requests\Objects\Information\OfficialTableRequest;
use App\Http\Requests\Objects\Information\OfficialRequest;

use App\Dto\BaseSearchDto;
use App\Dto\DataBanks\TemplateFileStoreDto;
use App\Dto\Objects\Information\OfficialTableDto;
use App\Dto\Objects\Information\OfficialDto;

use App\Models\Objects\ObjectModel;
use App\Services\Objects\Information\OfficialService;
use App\Repositories\Objects\Information\OfficialRepositoryInterface;

use App\Models\Objects\Information\Official;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\DataBanks\TemplateFileRequets;

class OfficialController extends Controller
{
    public function __construct(
        protected OfficialService $service,
        protected OfficialRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(ObjectModel $objectModel, BaseTableRequest $request): JsonResponse
    {
        $this->authorize('official_read');
        return $this->service->datatable($objectModel, BaseTableDto::from($request))->toJson();
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(ObjectModel $objectModel, OfficialRequest $request): void
    {
        $this->authorize('official_create');
        $this->service->store($objectModel, OfficialDto::from($request->validated()));
    }

    public function storeFile(ObjectModel $objectModel, Official $official, TemplateFileRequets $request): JsonResponse
    {
        return response()->json($this->service->storeFile($objectModel, $official, TemplateFileStoreDto::from($request->validated())));
    }

    public function deleteFile(ObjectModel $objectModel, Official $official, int $id): void
    {
        $this->service->deleteFile($official, $id);
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(ObjectModel $objectModel, Official $official): void
    {
        $this->authorize('official_destroy');
        $this->service->destroy($official);
    }
}
