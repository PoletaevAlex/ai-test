<?php
declare(strict_types=1);

namespace App\Http\Controllers\Objects\Design;

use App\Dto\Objects\Design\UpdateFromTableDto;
use App\Http\Requests\Objects\Design\DesignDocumentTableRequest;
use App\Http\Requests\Objects\Design\DesignDocumentRequest;

use App\Dto\Objects\Design\DesignDocumentTableDto;
use App\Dto\Objects\Design\DesignDocumentDto;

use App\Http\Requests\Objects\Design\UpdateFromTableRequest;
use App\Models\Objects\ObjectModel;
use App\Services\Objects\Design\DesignDocumentService;
use App\Repositories\Objects\Design\DesignDocumentRepositoryInterface;

use App\Models\Objects\Design\DesignDocument;

use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;

class DesignDocumentController extends Controller
{
    public function __construct(
        protected DesignDocumentService $service,
        protected DesignDocumentRepositoryInterface $repository
    )
    {}

    public function datatable(DesignDocumentTableRequest $request, ObjectModel $objectModel,  string $draft): JsonResponse
    {
        $this->authorize('designDocument_read');
        return $this->service->datatable(DesignDocumentTableDto::from($request), $objectModel, $draft)->toJson();
    }

    public function store(DesignDocumentRequest $request, ObjectModel $objectModel): void
    {
        $this->authorize('designDocument_create');
        $this->service->store(DesignDocumentDto::from(
            array_merge($request->validated(), ['object_id' => $objectModel->id])
        ));
    }


    public function update(ObjectModel $objectModel, DesignDocument $designDocument, DesignDocumentRequest $request): void
    {
        $this->authorize('designDocument_update');
        $this->service->update($designDocument, DesignDocumentDto::from(
            array_merge($request->validated(), ['object_id' => $objectModel->id])
        ));
    }

    public function destroy(ObjectModel $objectModel, DesignDocument $designDocument): void
    {
        $this->authorize('designDocument_destroy');
        $this->service->destroy($designDocument);
    }

    public function updateFromTable(ObjectModel $objectModel, DesignDocument $designDocument, UpdateFromTableRequest $request): void
    {
        $this->authorize('designDocument_update');
        $this->service->updateFromTable($designDocument, UpdateFromTableDto::from($request->validated()));
    }

    public function move(ObjectModel $objectModel, DesignDocument $designDocument): void
    {
        $this->authorize('designDocument_update');
        $this->service->move($designDocument);
    }
}
