<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Information\Gpr;

use App\Http\Requests\Objects\Gpr\ContractChartRequest;

use App\Dto\Objects\Gpr\ContractChartDto;

use App\Models\Objects\ObjectModel;
use App\Services\Objects\Gpr\ContractChartService;
use App\Repositories\Objects\Gpr\ContractChartRepositoryInterface;

use App\Models\Objects\Gpr\ContractChart;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class ContractChartController extends Controller
{
    public function __construct(
        protected ContractChartService $service,
        protected ContractChartRepositoryInterface $repository
    )
    {}


    public function store(ObjectModel $objectModel, ContractChartRequest $request): JsonResponse
    {
        return response()->json($this->repository->store($objectModel, ContractChartDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(ObjectModel $objectModel, ContractChart $contractChart, ContractChartRequest $request): void
    {
        $this->repository->update($contractChart, ContractChartDto::from($request->validated()));
    }

    public function destroy(ObjectModel $objectModel, ContractChart $contractChart): void
    {
        $this->service->destroy($contractChart);
    }
}
