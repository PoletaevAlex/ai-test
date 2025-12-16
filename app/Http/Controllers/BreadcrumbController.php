<?php

namespace App\Http\Controllers;

use App\Repositories\Breadcrumb\BreadCrumbRepositoryInterface;

class BreadcrumbController extends Controller
{
    public function __construct(
        protected BreadCrumbRepositoryInterface $repository
    )
    {}

    public function getTitle(string $model, int $id): \Illuminate\Http\JsonResponse
    {
        return response()->json($this->repository->getBreadcrumbTitle($id));
    }
}
