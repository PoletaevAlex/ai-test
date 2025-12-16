<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects;

use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\Objects\DataTemplateRequest;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\DataTemplateDto;

use App\Repositories\Objects\DataTemplateRepositoryInterface;

use App\Models\Objects\DataTemplate;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class DataTemplateController extends Controller
{
    public function __construct(
        protected DataTemplateRepositoryInterface $repository
    )
    {}

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(DataTemplateRequest $request): void
    {
        $this->repository->store(DataTemplateDto::from($request->validated()));
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(string $type, DataTemplate $dataTemplate, DataTemplateRequest $request): void
    {
        $this->repository->update($dataTemplate, DataTemplateDto::from($request->validated()));
    }
}
