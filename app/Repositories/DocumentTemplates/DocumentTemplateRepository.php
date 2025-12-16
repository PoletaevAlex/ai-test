<?php
declare(strict_types=1);

namespace App\Repositories\DocumentTemplates;

use App\Dto\BaseSearchDto;
use App\Models\DocumentTemplates\DocumentTemplate;
use App\Repositories\Breadcrumb\BreadCrumbRepositoryInterface;
use App\Repositories\ReferenceBooks\DocumentTypeRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Pagination\LengthAwarePaginator;

class DocumentTemplateRepository implements DocumentTemplateRepositoryInterface, BreadCrumbRepositoryInterface
{
    public function __construct(protected DocumentTypeRepositoryInterface $repository)
    {}

    public function search(BaseSearchDto $request): LengthAwarePaginator
    {
        $query = DocumentTemplate::select(['id', 'name'])
            ->when($request->q !== null, function ($query) use ($request) {
                $query->where('name', 'ilike', prepare_keyword($request->q ?? ''));
            })
            ->when(request()->order === null, function ($query) {
                $query->orderByDesc('id');
            });
        if ($request->params !== null) {
            foreach ($request->params as $key => $value) {
                /**
                 * @var string $key
                 */
                if ($key === 'chapter') {
                    $query = $query->where(function($query) use ($value) {
                        foreach ($value as $item) {
                            $query->orWhereJsonContains('chapter', $item);
                        }
                    });
                    continue;
                }
                if (is_array($value)) {
                    $query = $query->whereIn($key, $value);
                } else {
                    $query = $query->where($key, $value);
                }
            }
        }
        return $query->orderBy('name')
            ->paginate(15);
    }

    public function datatableBuilder(): Builder
    {
        return DocumentTemplate::select('document_templates.id as id', 'created_at', 'document_templates.name as name', 'file', 'chapter', 'comment')
            ->selectRaw('document_type.name as document_type')
            ->leftJoinSub($this->repository->getNotDeleted(), 'document_type', function (JoinClause $join){
                $join->on('document_templates.document_type_id', '=', 'document_type.id');
            });
    }

    public function getBreadcrumbTitle(int $id): string
    {
        return DocumentTemplate::find($id)->name;
    }

    public function find(int $id): ?DocumentTemplate
    {
        return DocumentTemplate::find($id);
    }
}
