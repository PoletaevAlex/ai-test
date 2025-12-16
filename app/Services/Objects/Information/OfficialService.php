<?php
declare(strict_types=1);

namespace App\Services\Objects\Information;

use App\Dto\BaseTableDto;
use App\Dto\DataBanks\FileStoreDto;
use App\Dto\DataBanks\TemplateFileStoreDto;
use App\Dto\Files\FileDiskDto;
use App\Dto\Objects\Information\OfficialDto;
use App\Dto\Users\FormationDataFileDto;
use App\Facades\FileSystemFacade;
use App\Jobs\GenerateDocumentFromTemplate;
use App\Models\Objects\Information\Official;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Information\OfficialRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class OfficialService
{
    public function __construct(
        protected OfficialRepositoryInterface $repository
    )
    {}

    public function store(ObjectModel $objectModel, OfficialDto $dto): void
    {
        $allId = $this->repository->getAll($objectModel)->pluck('data_bank_id');
        $now = now();
        $lastNumber = $this->repository->getMaxNumberByObjectId($objectModel);
        $result =  collect($dto->dataBanks)
            ->filter(fn ($item) => !$allId->contains($item))
            ->map(function ($item, $index) use ($objectModel, $now, $lastNumber) {
            return [
                'number' => $lastNumber + $index + 1,
                'data_bank_id' => $item,
                'object_id' => $objectModel->id,
                'created_at' => $now,
                'updated_at' => $now
            ];
        });
        $this->repository->insertArray($result->toArray());
    }

    public function storeFile(ObjectModel $objectModel, Official $official, TemplateFileStoreDto $dto): Collection
    {
        $arrayFile = $official->array_files ?? collect([]);
        if ($dto->documentTemplateId !== null) {
            GenerateDocumentFromTemplate::dispatch(
                documentTemplateId: $dto->documentTemplateId,
                objectId: $objectModel->id,
                storagePath: 'official',
                model: $official,
                user: Auth::user(),
                name: $dto->name
            );
            return $arrayFile->sortByDesc('id');
        }
        $path = FileSystemFacade::storeFile($dto->file, 'official', (string) $official->id);
        $newFileDto = FileSystemFacade::getInfoFile(FormationDataFileDto::from([
            'name' => $dto->name,
            'id' => Carbon::now()->timestamp,
            'full_path' => route('href_document', FileSystemFacade::getDisk($path)->toArray()),
            'path' => $path,
            'file' => $dto->file,
            'date' => Carbon::now()->format('m.d.Y')
        ]));
        $arrayFile->push($newFileDto->toArray());
        $official->array_files = $arrayFile;
        $official->save();
        return $arrayFile->sortByDesc('id');
    }

    public function deleteFile(Official $official, int $id): void
    {
        $files = collect($official->array_files);
        $deleteFile = $files->where('id', $id)->first();
        FileSystemFacade::deleteFile(FileDiskDto::from(
            FileSystemFacade::getDisk($deleteFile['path'])
        ));
        $official->array_files = $files->filter(fn ($item) => $item['id'] !== $id);
        $official->save();
    }

    public function destroy(Official $official)
    {
        $official->delete();
    }

    public function datatable(ObjectModel $objectModel, BaseTableDto $dto): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder($objectModel))
            ->setTransformer(function (Official $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($dto) {
            });
    }

}
