<?php
declare(strict_types=1);

namespace App\Http\Controllers\Folders;

use App\Dto\Folders\CategoryFolderListDto;
use App\Dto\Folders\CategoryMoveDto;
use App\Http\Requests\BaseSearchRequest;
use App\Http\Requests\Folders\CategoryFolderRequest;

use App\Dto\BaseSearchDto;
use App\Dto\Folders\CategoryFolderDto;

use App\Http\Requests\Folders\CategoryMoveRequest;
use App\Models\Objects\ObjectModel;
use App\Services\Folders\CategoryFolderService;
use App\Repositories\Folders\CategoryFolderRepositoryInterface;

use App\Models\Folders\CategoryFolder;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class CategoryFolderController extends Controller
{
    public function __construct(
        protected CategoryFolderService $service,
        protected CategoryFolderRepositoryInterface $repository
    )
    {}

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function list(string $type, ?ObjectModel $objectModel = null): JsonResponse
    {
        return response()->json($this->service->list(CategoryFolderListDto::from([
            'type' => $type,
            'objectModel' => $objectModel
        ])));
    }

    public function move(CategoryMoveRequest $request, string $type, ?ObjectModel $objectModel = null): void
    {
        $this->service->move(
            CategoryMoveDto::from([
                'data' => $request->get('data'),
                'objectModel' => $objectModel
            ])
        );
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function store(string $type, CategoryFolderRequest $request): JsonResponse
    {
        return response()->json($this->service->store(
            CategoryFolderDto::from(array_merge($request->validated(), ['type' => $type])))
        );
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     */
    public function update(string $type, CategoryFolder $categoryFolder, CategoryFolderRequest $request): void
    {
        $this->service->update($categoryFolder,
            CategoryFolderDto::from(array_merge($request->validated(), ['type' => $type]))
        );
    }

    /**
     * @throws \Illuminate\Auth\Access\AuthorizationException
     * @throws \Illuminate\Validation\ValidationException
     */
    public function destroy(string $type, CategoryFolder $categoryFolder): void
    {
        $this->service->destroy($categoryFolder);
    }
}
