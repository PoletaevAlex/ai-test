<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\Breadcrumb\BreadcrumbModelEnum;
use App\Enums\Contracts\ContractTypeEnum;
use App\Enums\Objects\GprEnum;
use App\Repositories\Breadcrumb\BreadCrumbRepositoryInterface;
use App\Repositories\Contracts\ContractRepository;
use App\Repositories\Contracts\ContractRepositoryInterface;
use App\Repositories\Contracts\SubcontractRepository;
use App\Repositories\DataBanks\CustomerRepository;
use App\Repositories\DocumentTemplates\DocumentTemplateRepository;
use App\Repositories\Objects\Design\CipherLogicInterface;
use App\Repositories\Objects\Design\DesignDocumentRepository;
use App\Repositories\Objects\Design\DesignStatusTzkRepository;
use App\Repositories\Objects\Design\DocumentDknRepository;
use App\Repositories\Objects\Design\EstimateRepository;
use App\Repositories\Objects\Expertise\ExpertiseFileRepository;
use App\Repositories\Objects\Gpr\ContractChartRepository;
use App\Repositories\Objects\Gpr\GanttRepositoryInterface;
use App\Repositories\Objects\Information\DesignDocumentationRepository;
use App\Repositories\Roles\RoleRepository;
use App\Repositories\Users\UserRepository;
use App\Services\Ciphers\CipherLogicService;
use App\Services\Ciphers\CipherLogicServiceInterface;
use App\Services\Objects\Gpr\DesignGanttService;
use App\Services\Objects\Gpr\GanttInterface;
use App\Services\Objects\Gpr\GanttService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class  StateServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register()
    {
        Route::matched(function () {
            if (Route::currentRouteName() === 'get_breadcrumb') {
                $model = (string) request()->route()->model;
                switch ($model) {
                    case BreadcrumbModelEnum::USER->value:
                        $this->app->bind(
                            BreadCrumbRepositoryInterface::class,
                            UserRepository::class
                        );
                        break;
                    case BreadcrumbModelEnum::ROLE->value:
                        $this->app->bind(
                            BreadCrumbRepositoryInterface::class,
                            RoleRepository::class
                        );
                        break;
                    case BreadcrumbModelEnum::DOCUMENT_TEMPLATE->value:
                        $this->app->bind(
                            BreadCrumbRepositoryInterface::class,
                            DocumentTemplateRepository::class
                        );
                        break;
                    case BreadcrumbModelEnum::CUSTOMER->value:
                        $this->app->bind(
                            BreadCrumbRepositoryInterface::class,
                            CustomerRepository::class
                        );
                        break;
                }
            }
            if (request()->is('*/contracts/*')) {
                $contractType = request()->route('contract_type');
                switch ($contractType) {
                    case ContractTypeEnum::CONTRACT->value:
                        $this->app->bind(
                            ContractRepositoryInterface::class,
                                    ContractRepository::class
                        );
                        break;
                    case ContractTypeEnum::SUBCONTRACT->value:
                        $this->app->bind(
                            ContractRepositoryInterface::class,
                            SubcontractRepository::class
                        );
                        break;
                }
            }
            if (request()->is('*/objects/gpr/*/*/list/*')) {
                $type = request()->route('type');
                switch ($type) {
                    case GprEnum::CONTRACT->value:
                        $this->app->bind(
                            GanttInterface::class,
                            GanttService::class
                        );
                        $this->app->bind(
                            GanttRepositoryInterface::class,
                            ContractChartRepository::class
                        );
                        break;
                    case GprEnum::DESIGN->value:
                        $this->app->bind(
                            GanttInterface::class,
                            DesignGanttService::class
                        );
                        $this->app->bind(
                            GanttRepositoryInterface::class,
                            DesignDocumentationRepository::class
                        );
                        break;
                }
            }
            if (request()->is('*/objects/design/*/status-tzk*')) {
                $this->app->bind(
                    CipherLogicInterface::class,
                    DesignStatusTzkRepository::class
                );
            }

            if (request()->is('*/objects/design/*/design-document*')) {
                $this->app->bind(
                    CipherLogicInterface::class,
                    DesignDocumentRepository::class
                );
            }

            if (request()->is('*/objects/design/*/document-dkn*')) {
                $this->app->bind(
                    CipherLogicInterface::class,
                    DocumentDknRepository::class
                );
            }

            if (request()->is('*/objects/design/*/estimate*')) {
                $this->app->bind(
                    CipherLogicInterface::class,
                    EstimateRepository::class
                );
            }

            if (request()->is('*/objects/expertise/*/files*')) {
                $this->app->bind(
                    CipherLogicInterface::class,
                    ExpertiseFileRepository::class
                );
            }


        });
    }

}
