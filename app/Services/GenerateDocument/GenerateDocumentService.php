<?php

declare(strict_types=1);

namespace App\Services\GenerateDocument;

use App\Dto\Files\GeneratedFileDto;
use App\Dto\Objects\Information\GenerateDocumentDto;
use App\Enums\Placeholders\ContractPlaceholderEnum;
use App\Enums\Placeholders\ExpertisePlaceholderEnum;
use App\Enums\Placeholders\ObjectPlaceholderEnum;
use App\Enums\Placeholders\TownPlaceholderEnum;
use App\Facades\FileSystemFacade;
use App\Models\Objects\ObjectModel;
use App\Repositories\DataBanks\DataBankRepositoryInterface;
use App\Repositories\DocumentTemplates\DocumentTemplateRepositoryInterface;
use App\Repositories\Objects\PlaceholderObjectRepositoryInterface;
use App\Repositories\Users\UserRepositoryInterface;
use App\Services\GenerateDocument\GenerateDocumentServiceInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\TemplateProcessor;
use Spatie\LaravelData\Data;

class GenerateDocumentService implements GenerateDocumentServiceInterface
{
    public function __construct(
        protected DocumentTemplateRepositoryInterface $templateRepository,
        protected PlaceholderObjectRepositoryInterface $objectRepository,
        protected UserRepositoryInterface $userRepository,
        protected DataBankRepositoryInterface $dataBankRepository,
    ) {
    }

    public function generate(int $templateId, int $objectId, GenerateDocumentDto $dto, ?string $name = null, ?Data $additionalData = null): void
    {
        $generatedFile = $this->generateFile($templateId, $objectId, $additionalData);
        $file = FileSystemFacade::storeFileInfo($generatedFile, $dto->storagePath, (string) $dto->model->id);
        $dto->model->generatedFile = GeneratedFileDto::from([
            'name' => $file->name,
            'path' => $file->path,
            'generatedFile' => $generatedFile,
            'customName' => $name,
        ]);
        $dto->model->save();
    }

    public function generateFile(int $templateId, int $objectId, ?Data $additionalData = null): UploadedFile
    {
        $template = $this->templateRepository->find($templateId);
        if (!$template) {
            throw new \Exception("Template model with ID {$templateId} not found.");
        }

        $rawPath = $template->getRawOriginal('file');
        if (!$rawPath) {
            throw new \Exception("Template model with ID {$templateId} has no file path.");
        }

        $safeFilename = $template->name . '.' . pathinfo($rawPath, PATHINFO_EXTENSION);

        $fileDiskDto = FileSystemFacade::getDisk($rawPath);

        $templateLocalPath = Storage::disk($fileDiskDto->disk)->path($fileDiskDto->path);
        if (!Storage::disk($fileDiskDto->disk)->exists($fileDiskDto->path)) {
            throw new \Exception("Template file not found at path: {$templateLocalPath}");
        }

        $object = $this->objectRepository->findDataForTemplate($objectId);
        if (!$object) {
            throw new \Exception("Object model with ID {$objectId} not found.");
        }

        $templateProcessor = $this->populateTemplate($templateLocalPath, $object,  $additionalData);

        $tempDir = storage_path('app/imports');
        $finalFilePath = tempnam($tempDir, 'docgen_'); 
        $templateProcessor->saveAs($finalFilePath);

        return new UploadedFile(
            path: $finalFilePath,
            originalName: $safeFilename,
            test: true
        );
    }

    private function populateTemplate(string $templateLocalPath, ObjectModel $object, ?Data $additionalData = null): TemplateProcessor
    {
        $templateProcessor = new TemplateProcessor($templateLocalPath);

        foreach (ObjectPlaceholderEnum::cases() as $placeholder) {
            $propertyName = $placeholder->value;
            $templateProcessor->setValue($propertyName, $object?->{$propertyName});
        }

        foreach (TownPlaceholderEnum::cases() as $placeholder) {
            $propertyName = $placeholder->value;
            $templateProcessor->setValue($propertyName, $object?->{$propertyName});
        }

        foreach (ContractPlaceholderEnum::cases() as $placeholder) {
            $propertyName = $placeholder->value;
            $templateProcessor->setValue($propertyName, $object?->{$propertyName});
        }

        foreach (ExpertisePlaceholderEnum::cases() as $placeholder) {
            $propertyName = $placeholder->value;
            $templateProcessor->setValue($propertyName, $object?->{$propertyName});
        }

        $users = $this->userRepository->getList();
        foreach ($users as $user) {
            $templateProcessor->setValue(sprintf('user_%d', $user->id), $user->name);
        }

        $dataBanks = $this->dataBankRepository->getList();
        foreach ($dataBanks as $dataBank) {
            $templateProcessor->setValue(sprintf('contact_person_%d', $dataBank->id), $dataBank->fio);
        }

        if ($additionalData) {
            foreach ($additionalData->toArray() as $key => $value) {
                $templateProcessor->setValue($key, $value ?? '');
            }
        }
        return $templateProcessor;
    }
}