<?php

namespace App\Http\Controllers\DataBanks;

use App\Dto\BaseSearchDto;
use App\Dto\DataBanks\FileStoreDto;
use App\Http\Controllers\Controller;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\DataBanks\FileRequest;
use App\Models\DataBanks\DataBank;
use App\Repositories\DataBanks\DataBankRepositoryInterface;
use App\Services\DataBanks\FileDataBankService;
use Illuminate\Http\JsonResponse;

class DataBankController extends Controller
{
    public function __construct(
        protected FileDataBankService $fileDataBankService,
        protected DataBankRepositoryInterface $repository
    )
    {}

    public function search(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->search(BaseSearchDto::from($request->validated())));
    }

    public function storeFile(DataBank $dataBank, FileRequest $request): JsonResponse
    {
        return response()->json($this->fileDataBankService->storeFile($dataBank, FileStoreDto::from($request->validated())));
    }

    public function deleteFile(DataBank $dataBank, int $id): void
    {
        $this->fileDataBankService->deleteFile($dataBank, $id);
    }

    public function searchWithData(BaseSearchRequest $request): JsonResponse
    {
        return response()->json($this->repository->searchWithData(BaseSearchDto::from($request->validated())));
    }
}
