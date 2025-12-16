<?php
declare(strict_types=1);

namespace App\Services\TepReferenceBooks;

use App\Dto\BaseTableDto;
use App\Dto\ImportFileDto;
use App\Dto\TepReferenceBooks\TepReferenceBookDto;
use App\Enums\ExcelImportEnum;
use App\Jobs\ProcessExcelImport;
use App\Models\TepReferenceBooks\TepReferenceBook;
use App\Repositories\TepReferenceBooks\TepReferenceBookRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Database\Eloquent\Builder;

class TepReferenceBookService
{
    public function __construct(
        protected TepReferenceBookRepositoryInterface $repository
    )
    {}

    public function destroy(TepReferenceBook $tepReferenceBook): void
    {
        if ($tepReferenceBook->checkRelations()) {
            throw ValidationException::withMessages(['relation_exists' => __('message.destroy_element')]);
        }
        $tepReferenceBook->delete();
    }

    public function datatable(BaseTableDto $request): EloquentDataTable
    {
        return DataTables::eloquent($this->repository->datatableBuilder())
            ->setTransformer(function (TepReferenceBook $model) {
                return $model->toArray();
            })
            ->filter(function (Builder $query) use ($request) {
                $this->applyFilters($query, $request);
            });
    }

    private function applyFilters(Builder $query, BaseTableDto $request): void
    {
        if ($request->search !== null) {
            $query->where(function (Builder $query) use ($request) {
                $query->where('address', 'ilike', prepare_keyword($request->search))
                    ->orWhereRaw("parameter->>'name' ilike ?", [prepare_keyword($request->search)])
                    ->orWhereRaw("parameter->>'value' ilike ?", [prepare_keyword($request->search)]);
            });
        }
    }

    public function deleteParameter(TepReferenceBook $tepReferenceBook, int $parameterId): void
    {
        $parameters = $tepReferenceBook->parameters;
        $index = array_search($parameterId, array_column($parameters, 'id'));
        if (count($parameters) === 1 && $index >= 0) {
            $tepReferenceBook->delete();
            return;
        }
        unset($parameters[$index]);
        $tepReferenceBook->parameters = array_values($parameters);
        $tepReferenceBook->save();
    }

    public function import(ImportFileDto $dto): void
    {
        $filePath = $dto->file->store('imports');
        ProcessExcelImport::dispatch(Auth::user(), ExcelImportEnum::TEP_REFERENCE_BOOK->value, storage_path('app/' . $filePath));
    }

    public function saveByName(TepReferenceBookDto $dto): void
    {
        $currentTepReference = $this->repository->getByAddress($dto->address);
        if ($currentTepReference !== null) {
            $this->repository->update($currentTepReference, $dto);
            return;
        }
        $this->repository->insert($dto);
    }
}
