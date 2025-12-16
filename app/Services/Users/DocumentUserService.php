<?php
declare(strict_types=1);

namespace App\Services\Users;

use App\Dto\Files\FileDiskDto;
use App\Dto\Files\FolderDto;
use App\Dto\Users\DocumentUserDto;
use App\Dto\Users\FileStoreDto;
use App\Dto\Users\FormationDataFileDto;
use App\Dto\Users\SaveFileDto;
use App\Models\User;
use App\Models\Users\DocumentUser;
use App\Repositories\Users\DocumentUserRepositoryInterface;
use App\Services\Files\FileSystemInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class DocumentUserService
{
    public function __construct(
        protected DocumentUserRepositoryInterface $repository,
        protected FileSystemInterface $fileSystem
    )
    {}

    public function store(User $user, DocumentUserDto $dto): Collection
    {
        $user->documentUsers()->create($dto->toArray());
        return $this->repository->eloquentList($user)->get();
    }

    public function update(User $user, DocumentUser $documentUser, DocumentUserDto $dto): Collection
    {
        $documentUser->update($dto->toArray());
        return $this->repository->eloquentList($user)->get();
    }

    public function destroy(User $user, DocumentUser $documentUser)
    {
        $this->fileSystem->deleteFolder(FolderDto::from([
            'disk' => 'users',
            'path' => "$user->id/documents/$documentUser->id"
        ]));
        $documentUser->delete();
    }

    public function lists(User $user): Collection
    {
        $eloquent = $this->repository->eloquentList($user);
        return $eloquent->get();
    }


    public function storeFile(User $user, FileStoreDto $dto): Collection
    {
        /**
         * @var DocumentUser $element
         */
        $element = $this->repository->getId($user, $dto->sectionId);
        $files = $element->array_files;
        /**
         * @var SaveFileDto $newFileDto
         */
        $path = $this->fileSystem->storeFile($dto->file, 'users', "$user->id/documents/$element->id");
        $newFileDto = $this->fileSystem->getInfoFile(FormationDataFileDto::from([
            'name' => $dto->name,
            'id' => Carbon::now()->timestamp,
            'full_path' => route('href_document', $this->fileSystem->getDisk($path)->toArray()),
            'path' => $path,
            'file' => $dto->file,
            'date' => Carbon::now()->format('m.d.Y')
        ]));
        array_push($files, $newFileDto->toArray());
        $element->array_files = $files;
        $element->save();
        return $this->repository->eloquentList($user)->get();
    }

    public function deleteFile(user $user, DocumentUser $documentUser, int $id): void
    {
        /**
         * @var DocumentUser $element
         */
        $element = $this->repository->getId($user, $documentUser->id);
        $files = collect($element->array_files);
        $deleteFile = $files->where('id', $id)->first();
        $this->fileSystem->deleteFile(FileDiskDto::from(
            $this->fileSystem->getDisk($deleteFile['path'])
        ));
        $element->array_files = $files->filter(fn ($item) => $item['id'] !== $id);
        $element->save();
    }
}
