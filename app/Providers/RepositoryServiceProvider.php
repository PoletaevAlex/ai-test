<?php

namespace App\Providers;

use App\Models\Objects\DataTemplate;
use App\Repositories\DataBanks\CustomerRepository;
use App\Repositories\DataBanks\CustomerRepositoryInterface;
use App\Repositories\DataBanks\DataBankRepository;
use App\Repositories\DataBanks\DataBankRepositoryInterface;
use App\Repositories\DataBanks\LocalBodyRepository;
use App\Repositories\DataBanks\LocalBodyRepositoryInterface;
use App\Repositories\DataBanks\OtherContactRepository;
use App\Repositories\DataBanks\OtherContactRepositoryInterface;
use App\Repositories\DataBanks\PrivatePhoneRepository;
use App\Repositories\DataBanks\PrivatePhoneRepositoryInterface;
use App\Repositories\DataBanks\SubcontractorRepository;
use App\Repositories\DataBanks\SubcontractorRepositoryInterface;
use App\Repositories\DocumentTemplates\DocumentTemplateRepository;
use App\Repositories\DocumentTemplates\DocumentTemplateRepositoryInterface;
use App\Repositories\Folders\CategoryFolderRepository;
use App\Repositories\Folders\CategoryFolderRepositoryInterface;
use App\Repositories\Notification\NotificationRepository;
use App\Repositories\Notification\NotificationRepositoryInterface;
use App\Repositories\Objects\DataTemplateRepository;
use App\Repositories\Objects\DataTemplateRepositoryInterface;
use App\Repositories\Objects\Design\AccessLetterRepository;
use App\Repositories\Objects\Design\AccessLetterRepositoryInterface;
use App\Repositories\Objects\Design\DesignDocumentRepository;
use App\Repositories\Objects\Design\DesignDocumentRepositoryInterface;
use App\Repositories\Objects\Design\DesignStatusTzkRepository;
use App\Repositories\Objects\Design\DesignStatusTzkRepositoryInterface;
use App\Repositories\Objects\Design\PhotoReportRepository;
use App\Repositories\Objects\Design\PhotoReportRepositoryInterface;
use App\Repositories\Objects\Design\DocumentDknRepository;
use App\Repositories\Objects\Design\DocumentDknRepositoryInterface;
use App\Repositories\Objects\Design\EstimateRepository;
use App\Repositories\Objects\Design\EstimateRepositoryInterface;
use App\Repositories\Objects\Design\TeoRepository;
use App\Repositories\Objects\Design\TeoRepositoryInterface;
use App\Repositories\Objects\Expertise\AdditionalAgreementRepository;
use App\Repositories\Objects\Expertise\AdditionalAgreementRepositoryInterface;
use App\Repositories\Objects\Expertise\ExpertAppointmentRepository;
use App\Repositories\Objects\Expertise\ExpertAppointmentRepositoryInterface;
use App\Repositories\Objects\Expertise\ExpertiseFileRepository;
use App\Repositories\Objects\Expertise\ExpertiseFileRepositoryInterface;
use App\Repositories\Objects\Expertise\ExpertiseInfoRepository;
use App\Repositories\Objects\Expertise\ExpertiseInfoRepositoryInterface;
use App\Repositories\Objects\Expertise\ExpertRepository;
use App\Repositories\Objects\Expertise\ExpertRepositoryInterface;
use App\Repositories\Objects\Gpr\ContractChartRepository;
use App\Repositories\Objects\Gpr\ContractChartRepositoryInterface;
use App\Repositories\Objects\Information\AuctionDocumentRepository;
use App\Repositories\Objects\Information\AuctionDocumentRepositoryInterface;
use App\Repositories\Objects\Information\ContractManagerRepository;
use App\Repositories\Objects\Information\ContractManagerRepositoryInterface;
use App\Repositories\Objects\Information\DesignDocumentationRepository;
use App\Repositories\Objects\Information\DesignDocumentationRepositoryInterface;
use App\Repositories\Objects\Information\DocumentOpenRepository;
use App\Repositories\Objects\Information\DocumentOpenRepositoryInterface;
use App\Repositories\Objects\Information\IrdRepository;
use App\Repositories\Objects\Information\IrdRepositoryInterface;
use App\Repositories\Objects\Information\OfficialRepository;
use App\Repositories\Objects\Information\OfficialRepositoryInterface;
use App\Repositories\Objects\Information\ParameterTownRepository;
use App\Repositories\Objects\Information\ParameterTownRepositoryInterface;
use App\Repositories\Objects\Information\TepObjectRepository;
use App\Repositories\Objects\Information\TepObjectRepositoryInterface;
use App\Repositories\Objects\ObjectRepository;
use App\Repositories\Objects\ObjectRepositoryInterface;
use App\Repositories\Objects\PlaceholderObjectRepository;
use App\Repositories\Objects\PlaceholderObjectRepositoryInterface;
use App\Repositories\ReferenceBooks\CauseStopRepository;
use App\Repositories\ReferenceBooks\CauseStopRepositoryInterface;
use App\Repositories\ReferenceBooks\CipherRepository;
use App\Repositories\ReferenceBooks\CipherRepositoryInterface;
use App\Repositories\ReferenceBooks\DocumentOpenObjectRepository;
use App\Repositories\ReferenceBooks\DocumentOpenObjectRepositoryInterface;
use App\Repositories\ReferenceBooks\DocumentTypeRepository;
use App\Repositories\ReferenceBooks\DocumentTypeRepositoryInterface;
use App\Repositories\ReferenceBooks\LinkPortalRepository;
use App\Repositories\ReferenceBooks\LinkPortalRepositoryInterface;
use App\Repositories\ReferenceBooks\ObstructingFactorRepository;
use App\Repositories\ReferenceBooks\ObstructingFactorRepositoryInterface;
use App\Repositories\ReferenceBooks\StatusDesignRepository;
use App\Repositories\ReferenceBooks\StatusDesignRepositoryInterface;
use App\Repositories\ReferenceBooks\StatusEstimateRepository;
use App\Repositories\ReferenceBooks\StatusEstimateRepositoryInterface;
use App\Repositories\ReferenceBooks\StatusFileRepository;
use App\Repositories\ReferenceBooks\StatusFileRepositoryInterface;
use App\Repositories\ReferenceBooks\StatusStartJobRepository;
use App\Repositories\ReferenceBooks\StatusStartJobRepositoryInterface;
use App\Repositories\ReferenceBooks\StatusTzkRepository;
use App\Repositories\ReferenceBooks\StatusTzkRepositoryInterface;
use App\Repositories\ReferenceBooks\SystemRepository;
use App\Repositories\ReferenceBooks\SystemRepositoryInterface;
use App\Repositories\Roles\RoleRepository;
use App\Repositories\Roles\RoleRepositoryInterface;
use App\Repositories\TepReferenceBooks\TepReferenceBookRepository;
use App\Repositories\TepReferenceBooks\TepReferenceBookRepositoryInterface;
use App\Repositories\Users\DocumentUserRepository;
use App\Repositories\Users\DocumentUserRepositoryInterface;
use App\Repositories\Users\UserRepository;
use App\Repositories\Users\UserRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public array $bindings = [
        UserRepositoryInterface::class => UserRepository::class,
        RoleRepositoryInterface::class => RoleRepository::class,
        DocumentUserRepositoryInterface::class => DocumentUserRepository::class,
        CipherRepositoryInterface::class => CipherRepository::class,
        ObstructingFactorRepositoryInterface::class => ObstructingFactorRepository::class,
        CauseStopRepositoryInterface::class => CauseStopRepository::class,
        LinkPortalRepositoryInterface::class => LinkPortalRepository::class,
        DocumentTypeRepositoryInterface::class => DocumentTypeRepository::class,
        StatusTzkRepositoryInterface::class => StatusTzkRepository::class,
        StatusDesignRepositoryInterface::class => StatusDesignRepository::class,
        StatusEstimateRepositoryInterface::class => StatusEstimateRepository::class,
        StatusFileRepositoryInterface::class => StatusFileRepository::class,
        SystemRepositoryInterface::class => SystemRepository::class,
        StatusStartJobRepositoryInterface::class => StatusStartJobRepository::class,
        DocumentOpenObjectRepositoryInterface::class => DocumentOpenObjectRepository::class,
        TepReferenceBookRepositoryInterface::class => TepReferenceBookRepository::class,
        DocumentTemplateRepositoryInterface::class => DocumentTemplateRepository::class,
        CustomerRepositoryInterface::class => CustomerRepository::class,
        LocalBodyRepositoryInterface::class => LocalBodyRepository::class,
        SubcontractorRepositoryInterface::class => SubcontractorRepository::class,
        OtherContactRepositoryInterface::class => OtherContactRepository::class,
        PrivatePhoneRepositoryInterface::class => PrivatePhoneRepository::class,
        DataBankRepositoryInterface::class => DataBankRepository::class,
        ObjectRepositoryInterface::class => ObjectRepository::class,
        PlaceholderObjectRepositoryInterface::class => PlaceholderObjectRepository::class,
        DesignDocumentationRepositoryInterface::class => DesignDocumentationRepository::class,
        AuctionDocumentRepositoryInterface::class => AuctionDocumentRepository::class,
        DataTemplateRepositoryInterface::class => DataTemplateRepository::class,
        IrdRepositoryInterface::class => IrdRepository::class,
        TepObjectRepositoryInterface::class => TepObjectRepository::class,
        ContractManagerRepositoryInterface::class => ContractManagerRepository::class,
        OfficialRepositoryInterface::class => OfficialRepository::class,
        ParameterTownRepositoryInterface::class => ParameterTownRepository::class,
        DocumentOpenRepositoryInterface::class => DocumentOpenRepository::class,
        ContractChartRepositoryInterface::class => ContractChartRepository::class,
        DesignStatusTzkRepositoryInterface::class => DesignStatusTzkRepository::class,
        AccessLetterRepositoryInterface::class => AccessLetterRepository::class,
        PhotoReportRepositoryInterface::class => PhotoReportRepository::class,
        TeoRepositoryInterface::class => TeoRepository::class,
        NotificationRepositoryInterface::class => NotificationRepository::class,
        DocumentDknRepositoryInterface::class => DocumentDknRepository::class,
        EstimateRepositoryInterface::class => EstimateRepository::class,
        ExpertiseInfoRepositoryInterface::class => ExpertiseInfoRepository::class,
        CategoryFolderRepositoryInterface::class => CategoryFolderRepository::class,
        ExpertRepositoryInterface::class => ExpertRepository::class,
        AdditionalAgreementRepositoryInterface::class => AdditionalAgreementRepository::class,
        ExpertiseFileRepositoryInterface::class => ExpertiseFileRepository::class,
        DesignDocumentRepositoryInterface::class => DesignDocumentRepository::class,
        ExpertiseFileRepositoryInterface::class => ExpertiseFileRepository::class,
        ExpertAppointmentRepositoryInterface::class => ExpertAppointmentRepository::class
    ];

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
    }
}
