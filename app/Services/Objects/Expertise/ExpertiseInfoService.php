<?php
declare(strict_types=1);

namespace App\Services\Objects\Expertise;

use App\Dto\Objects\Expertise\ExpertiseInfoDto;
use App\Facades\FileSystemFacade;
use App\Facades\GenerateDocumentFacade;
use App\Models\DocumentTemplates\DocumentTemplate;
use App\Models\Objects\ObjectModel;
use App\Repositories\Objects\Expertise\ExpertiseInfoRepositoryInterface;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExpertiseInfoService
{
    public function __construct(
        protected ExpertiseInfoRepositoryInterface $repository
    ) {
    }

    public function save(ExpertiseInfoDto $dto, ObjectModel $objectModel): void
    {
        $element = $this->repository->getByObjectId($objectModel);
        if ($element === null) {
            $element = $this->repository->store($objectModel, $dto);
        }
        $this->repository->update($element, $dto);
        if ($element->getRawOriginal('file_path') !== null) {
            FileSystemFacade::deleteFile(
                FileSystemFacade::getDisk($element->getRawOriginal('file_path'))
            );
        }
        if ($dto->file !== null) {
            $file = FileSystemFacade::storeFileInfo($dto->file, 'expertise_info', "$element->id");
            $element->file_path = $file->path;
            $element->file_name = $file->name;
            $element->save();
        }
    }

    public function deleteFile(ObjectModel $objectModel): void
    {
        $element = $this->repository->getByObjectId($objectModel);
        if ($element->getRawOriginal('file_path') !== null) {
            FileSystemFacade::deleteFile(
                FileSystemFacade::getDisk($element->getRawOriginal('file_path'))
            );
            $element->file_path = null;
            $element->file_name = null;
            $element->save();
        }
    }

    public function generateFile(ObjectModel $objectModel, DocumentTemplate $documentTemplate): BinaryFileResponse
    {
        $uploadedFile = GenerateDocumentFacade::generateFile($documentTemplate->id, $objectModel->id);
        return response()
            ->download(
                $uploadedFile->getRealPath(),
                $uploadedFile->getClientOriginalName()
            )
            ->deleteFileAfterSend(true);
    }
}
