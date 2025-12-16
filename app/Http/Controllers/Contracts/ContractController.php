<?php
declare(strict_types=1);

namespace App\Http\Controllers\Contracts;

use App\Enums\Contracts\ContractTypeEnum;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\Contracts\ContractFileRequest;
use App\Http\Requests\Contracts\ContractTableRequest;
use App\Http\Requests\Contracts\ContractRequest;

use App\Dto\BaseSearchDto;
use App\Dto\Contracts\ContractTableDto;
use App\Dto\Contracts\ContractDto;

use App\Services\Contracts\ContractorsService;
use App\Repositories\Contracts\ContractRepositoryInterface;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ContractController extends Controller
{
    public function __construct(
        protected ContractorsService $service,
        protected ContractRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function datatable(string $contractType, ContractTableRequest $request): JsonResponse
    {
        $this->authorize("{$contractType}_read");
        return $this->service->datatable(ContractTableDto::from($request->validated()))->toJson();
    }

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(string $contractType, ContractRequest $request): JsonResponse
    {
        $this->authorize("{$contractType}_create");
        return response()->json($this->service->store(ContractDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(string $contractType, int $contract, ContractRequest $request): void
    {
        $this->authorize("{$contractType}_update");
        $this->service->update($contract, ContractDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(string $contractType, int $contract): void
    {
        $this->authorize("{$contractType}_destroy");
        $this->service->destroy($contract);
    }

    public function downloadMultipleFiles(ContractFileRequest $request): BinaryFileResponse
    {
        return response()->download($this->service->generateZip($request->idFiles))
            ->deleteFileAfterSend(true);
    }
}
