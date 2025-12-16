<?php
declare(strict_types=1);

namespace App\Services\DocumentTemplates;

use App\Dto\DocumentTemplates\DocumentTemplateDto;
use App\Dto\DocumentTemplates\DocumentTemplateTableDto;
use App\Enums\DocumentTemplates\ChapterEnum;
use App\Enums\Placeholders\AccessLetterPlaceholderEnum;
use App\Enums\Placeholders\ContractPlaceholderEnum;
use App\Enums\Placeholders\DataBankPlaceholderEnum;
use App\Enums\Placeholders\DesignDocPlaceholderEnum;
use App\Enums\Placeholders\ExpertisePlaceholderEnum;
use App\Enums\Placeholders\ObjectPlaceholderEnum;
use App\Enums\Placeholders\TownPlaceholderEnum;
use App\Models\DataBanks\DataBank;
use App\Models\DocumentTemplates\DocumentTemplate;
use App\Models\User;
use App\Repositories\DocumentTemplates\DocumentTemplateRepositoryInterface;
use App\Services\Enums\EnumService;
use App\Services\Files\FileSystemInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;
use ZipArchive;

class DocumentTemplateService
{
    public function __construct(
        protected DocumentTemplateRepositoryInterface $repository,
        protected FileSystemInterface $fileSystem,
        protected EnumService $enumService
    ) {
    }

    public function store(DocumentTemplateDto $dto): void
    {
        $template = DocumentTemplate::create($dto->toArray());
        $template->file = $this->fileSystem->storeFile($dto->file, 'document_templates', "$template->id/avatars");
        $template->save();
    }

    public function edit(DocumentTemplate $documentTemplate)
    {
        return $documentTemplate->only(['id', 'name', 'file', 'document_type_id', 'chapter', 'comment']);
    }

    public function update(DocumentTemplate $documentTemplate, DocumentTemplateDto $dto)
    {
        $documentTemplate->update($dto->toArray());
        if ($dto->file !== null) {
            $this->fileSystem->deleteFile(
                $this->fileSystem->getDisk($documentTemplate->getRawOriginal('file'))
            );
            $documentTemplate->file = $this->fileSystem->storeFile($dto->file, 'document_templates', "$documentTemplate->id/avatars");
            $documentTemplate->save();
        }
    }

    /**
     * @throws ValidationException
     */
    public function destroy(DocumentTemplate $documentTemplate)
    {
        if ($documentTemplate->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $this->fileSystem->deleteFile(
            $this->fileSystem->getDisk($documentTemplate->getRawOriginal('file'))
        );
        $documentTemplate->delete();
    }

    public function datatable(DocumentTemplateTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (DocumentTemplate $model) {
                return $model->toArray();
            })
            ->orderColumn('document_type', function ($query, $order) {
                $query->orderBy('document_type.name', $order);
            })
            ->filter(function (Builder $query) use ($request) {
                $this->applyFilters($query, $request);
            });
    }

    private function applyFilters(Builder $query, DocumentTemplateTableDto $request): void
    {
        if ($request->search !== null) {
            $query->where(function (Builder $query) use ($request) {
                $search = prepare_keyword($request->search);
                $enumTranslation = $this->enumService->findByTranslation(ChapterEnum::class, 'enums/documentTemplates.chapters', $request->search);
                $query->whereRaw("lower(document_templates.name) like ?
                    OR lower(document_type.name) like ?", [
                        $search,
                        $search
                ])
                ->orWhere(function ($query) use ($enumTranslation) {
                    foreach ($enumTranslation as $enumValue) {
                        $query->orWhereJsonContains('chapter', $enumValue);
                    }
                });
            });
        }

        if (count($request->documentTypeId) > 0) {
            $query->whereIn('document_type_id', $request->documentTypeId);
        }

        if (count($request->chapter) > 0) {
            $query->whereJsonContains('chapter', $request->chapter[0]);
            if(count($request->chapter) > 1) {
                foreach ($request->chapter as $key => $enumValue) {
                    if ($key !== 0) {
                        $query->orWhereJsonContains('chapter', $enumValue);
                    }
                }
            }
        }
    }

    public function generateZip(array $idFiles): string
    {
        $documentTemplates = DocumentTemplate::whereIn('id', $idFiles)->get();

        $disk = Storage::disk('document_templates');
        $tempDir = 'temp';

        if (!$disk->exists($tempDir)) {
            $disk->makeDirectory($tempDir);
        }

        $zip = new ZipArchive();
        $zipFileName = 'documents_' . now()->format('Ymd_His') . '.zip';
        $zipPath = $tempDir . '/' . $zipFileName;
        $fullPath = $disk->path($zipPath);

        if ($zip->open($fullPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Failed to create zip archive');
        }

        $addedFiles = 0;
        foreach ($documentTemplates as $item) {
            $filePath = $item->getRawOriginal('file');
            $file = $this->fileSystem->getDisk($filePath);
            $file = Storage::disk($file->disk)->path($file->path);
            $zip->addFile($file, basename($file));
            $addedFiles++;
        }

        $zip->close();
        return $disk->path($zipPath);
    }

    public function getPlaceholders(): array
    {
        $placeholders = [
            'ContractPlaceholder' => enum_with_translation(ContractPlaceholderEnum::class, 'enums/placeholders/contract'),
            'DesignDocPlaceholder' => enum_with_translation(DesignDocPlaceholderEnum::class, 'enums/placeholders/design_doc'),
            'ExpertisePlaceholder' => enum_with_translation(ExpertisePlaceholderEnum::class, 'enums/placeholders/expertise'),
            'ObjectPlaceholder' => enum_with_translation(ObjectPlaceholderEnum::class, 'enums/placeholders/object'),
            'TownPlaceholder' => enum_with_translation(TownPlaceholderEnum::class, 'enums/placeholders/town'),
            'AccessLetterPlaceholder' => enum_with_translation(AccessLetterPlaceholderEnum::class, 'enums/placeholders/access_letter'),
            'DataBankPlaceholder' => $this->getDataBankPlaceholder(),
            'UserPlaceholder' => $this->getUserPlaceholder(),
        ];

       
        return $placeholders;
    }
    private function getUserPlaceholder()
    {
        $users = User::select('id', 'name')->get();
        return $users->map(function (User $user): array {
            return [
                'name' => $user->name,
                'value' => sprintf('user_%d', $user->id),
            ];

        })->all();
    }

    private function getDataBankPlaceholder()
    {
        //$staticDataBankPlaceholders = enum_with_translation(DataBankPlaceholderEnum::class, 'enums/placeholders/databank');
        $dataBanks = DataBank::select(['id', 'fio'])->get();

        $dynamicDataBankPlaceholders = $dataBanks->map(function (DataBank $dataBank) {
            return [
                'name' => $dataBank->fio,
                'value' => sprintf('contact_person_%d', $dataBank->id),
            ];
        })->all();

        return $dynamicDataBankPlaceholders;
    }
}