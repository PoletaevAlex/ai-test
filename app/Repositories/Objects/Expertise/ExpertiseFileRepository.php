<?php
declare(strict_types=1);

namespace App\Repositories\Objects\Expertise;

use App\Dto\BaseSearchDto;
use App\Dto\Objects\Expertise\ExpertiseFileDto;
use App\Dto\Objects\Expertise\ExpertiseFileTableDto;
use App\Enums\Objects\Expertise\FolderEnum;
use App\Enums\ReferenceBooks\StatusFileEnum;
use App\Models\Folders\CategoryFolder;
use App\Models\Objects\Design\CipherModel;
use App\Models\Objects\Expertise\ExpertiseFile;
use App\Models\User;
use App\Repositories\Folders\CategoryFolderRepositoryInterface;
use App\Repositories\Objects\Design\CipherLogicInterface;
use App\Repositories\ReferenceBooks\StatusFileRepositoryInterface;
use App\Dto\Folders\CategoryFolderListDto;
use App\Models\Contracts\Contract;
use App\Models\DataBanks\Customer;
use App\Models\Objects\ObjectModel;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Collection as SupportCollection;
use Illuminate\Support\Facades\DB;

class ExpertiseFileRepository implements ExpertiseFileRepositoryInterface, CipherLogicInterface
{
    public function __construct(
        protected StatusFileRepositoryInterface $statusFileRepository,
        protected CategoryFolderRepositoryInterface $categoryFolderRepository
    ) {
    }

    public function datatableBuilder(ExpertiseFileTableDto $dto): Builder
    {
        $categoryFolder = $this->categoryFolderRepository->getById($dto->categoryFolderId);
        $statusFile = $this->statusFileRepository->findByStatus(StatusFileEnum::NEED_CORRECTION->value);
        $query = ExpertiseFile::select('expertise_files.*')
            ->addSelect('users.name as user')
            ->addSelect('category_folders.name as folder')
            ->addSelect(DB::raw('COALESCE(expertise_files.parent_id, expertise_files.id) as group'))
            ->leftJoinSub(User::query(), 'users', function (JoinClause $join) {
                $join->on('expertise_files.user_id', '=', 'users.id');
            })
            ->leftJoinSub(CategoryFolder::query(), 'category_folders', function (JoinClause $join) {
                $join->on('expertise_files.category_folder_id', '=', 'category_folders.id');
            })
            ->where('expertise_files.object_id', $dto->objectId);
        if ($categoryFolder->system === FolderEnum::UNASSIGNED->value) {
            return $query->where(function ($item) use ($categoryFolder) {
                $item->whereNull('category_folder_id')
                    ->orWhere('category_folder_id', $categoryFolder->id);
            });
        }
        if ($categoryFolder->system === FolderEnum::REQUIRES_CORRECTION->value) {
            return $query->where(function ($item) use ($categoryFolder, $statusFile) {
                $item
                    ->where('status_file_id', $statusFile->id)
                    ->orWhere('category_folder_id', $categoryFolder->id);
            });
        }
        if ($categoryFolder->system != FolderEnum::ALL_FILES->value) {
            $query->where('category_folder_id', $dto->categoryFolderId);
        }
        return $query;
    }

    public function store(ExpertiseFileDto $dto): ExpertiseFile
    {
        return ExpertiseFile::create($dto->toArray());
    }

    public function update(ExpertiseFile $expertiseFile, ExpertiseFileDto $dto): void
    {
        $expertiseFile->update($dto->toArray());
    }

    private function builderParent(CipherModel $expertiseFile)
    {
        $expertiseFile = $expertiseFile->fresh();
        return ExpertiseFile::where('object_id', $expertiseFile->object_id)
            ->where('id', '<>', $expertiseFile->id)
            ->where('cipher', 'like', sprintf("%%%s%%", $expertiseFile->short_cipher))
            ->where('part', $expertiseFile->part);
    }

    public function getElementByCipher(CipherModel $expertiseFile): Collection
    {
        return $this->builderParent($expertiseFile)->get();
    }

    public function updateParent(CipherModel $expertiseFile): void
    {
        $this->builderParent($expertiseFile)
            ->update([
                'parent_id' => $expertiseFile->id
            ]);
    }

    public function isFileUsed(CipherModel $expertiseFile, string $path): bool
    {
        return false;
    }

    public function getByFolder(ObjectModel $objectModel, string $folderName): SupportCollection
    {
        $dto = CategoryFolderListDto::from([
            'type' => 'expertise_file',
            'objectModel' => $objectModel
        ]);

        $folders = $this->categoryFolderRepository->getFoldersRecursivelyBySystemName($dto, $folderName);

        if (empty($folders)) {
            return collect();
        }

        $folderIds = $folders->pluck('id');

        return ExpertiseFile::where('object_id', $objectModel->id)
            ->where('parent_id', null)
            ->whereIn('category_folder_id', $folderIds)
            ->get();
    }

    public function getExpertiseFileDeadlinesBeettwen(Carbon $startDate, Carbon $endDate): Collection
    {
        return ExpertiseFile::query()
            ->whereBetween('expertise_files.date_close', [
                $startDate,
                $endDate
            ])
            ->whereNull('expertise_files.parent_id')
            ->select([
                'expertise_files.id as id',
                'expertise_files.date_close as date_close',
                'expertise_files.object_id as object_id',
                'expertise_files.file_name as file_name',
                'category_folders.name as folder_name',
            ])
            ->selectRaw("CONCAT(objects.subject,' №', contracts.number, ' - ', customers.fio) as subject")
            ->leftJoinSub(ObjectModel::query(), 'objects', function (JoinClause $join) {
                $join->on('expertise_files.object_id', '=', 'objects.id');
            })
            ->leftJoinSub(Customer::query(), 'customers', function (JoinClause $join) {
                $join->on('customers.id', '=', 'objects.customer_id');
            })
            ->leftJoinSub(Contract::query(), 'contracts', function (JoinClause $join) {
                $join->on('contracts.id', '=', 'objects.contract_id');
            })
            ->leftJoinSub(CategoryFolder::query(), 'category_folders', function (JoinClause $join) {
                $join->on('category_folders.id', '=', 'expertise_files.category_folder_id');
            })
            ->get();
    }

    public function updateFolder(CipherModel $expertiseFile): void
    {
        $this->builderParent($expertiseFile)
            ->update([
                'category_folder_id' => $expertiseFile->category_folder_id
            ]);
    }

    public function isCipherClosed(ExpertiseFileDto $dto): bool
    {
        $shortCipher = preg_replace('/^(\d{2}-\d{2}-\d{2}).*$/', '$1', $dto->cipher);
        return ExpertiseFile::where('object_id', $dto->objectId)
            ->where('cipher', 'like', sprintf("%%%s%%", $shortCipher))
            ->where('part', $dto->part)
            ->whereNotNull('date_close')
            ->whereDate('date_close', '<=', Carbon::today())
            ->exists();
    }
}
