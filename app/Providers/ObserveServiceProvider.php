<?php

declare(strict_types=1);

namespace App\Providers;

use App\Models\Contracts\Contract;
use App\Models\DataBanks\Customer;
use App\Models\DataBanks\LocalBody;
use App\Models\DataBanks\OtherContact;
use App\Models\DataBanks\PrivatePhone;
use App\Models\DataBanks\Subcontractor;
use App\Models\Folders\CategoryFolder;
use App\Models\Objects\AuctionDocuments\AuctionDocument;
use App\Models\Objects\DataTemplate;
use App\Models\Objects\Design\DesignDocument;
use App\Models\Objects\Design\DesignStatusTzk;
use App\Models\Objects\Design\DocumentDkn;
use App\Models\Objects\Design\Estimate;
use App\Models\Objects\Expertise\ExpertiseFile;
use App\Models\Objects\Gpr\ContractChart;
use App\Models\Objects\Information\DocumentOpen;
use App\Models\Objects\Information\Ird;
use App\Models\Objects\Information\ParameterTown;
use App\Models\Objects\Information\TepObject;
use App\Models\ReferenceBooks\StatusTzk;
use App\Observers\Contractors\ContractObserver;
use App\Observers\DataBanks\CustomerObserver;
use App\Observers\DataBanks\LocalBodyObserver;
use App\Observers\DataBanks\OtherContactObserver;
use App\Observers\DataBanks\PrivatePhoneObserver;
use App\Observers\DataBanks\SubcontractorObserver;
use App\Observers\Folders\CategoryFolderObserver;
use App\Observers\Objects\AuctionDocumentObserver;
use App\Observers\Objects\ContractChartObserver;
use App\Observers\Objects\DataTemplateObserver;
use App\Observers\Objects\Design\DesignDocumentObserver;
use App\Observers\Objects\DesignStatusTzkObserver;
use App\Observers\Objects\DocumentDknObserver;
use App\Observers\Objects\DocumentOpenObserver;
use App\Observers\Objects\EstimateObserver;
use App\Observers\Objects\Expertise\ExpertiseFileObserver;
use App\Observers\Objects\IrdObserver;
use App\Observers\Objects\ParameterTownObserver;
use App\Observers\Objects\TepObjectObserver;
use Illuminate\Support\ServiceProvider;
use App\Models\Contracts\Subcontractor as SB;
use App\Models\Objects\Design\AccessLetter;
use App\Observers\Contractors\SubcontractorObserver as SBObserver;
use App\Observers\Objects\AccessLetterObserver;
use App\Models\Objects\Design\Teo;
use App\Models\Objects\Expertise\AdditionalAgreement;
use App\Observers\Objects\AdditionalAgreementObserver;
use App\Observers\Objects\TeoObserver;

class ObserveServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Customer::observe(CustomerObserver::class);
        LocalBody::observe(LocalBodyObserver::class);
        OtherContact::observe(OtherContactObserver::class);
        Subcontractor::observe(SubcontractorObserver::class);
        PrivatePhone::observe(PrivatePhoneObserver::class);
        Contract::observe(ContractObserver::class);
        SB::observe(SBObserver::class);
        AuctionDocument::observe(AuctionDocumentObserver::class);
        DataTemplate::observe(DataTemplateObserver::class);
        Ird::observe(IrdObserver::class);
        ParameterTown::observe(ParameterTownObserver::class);
        DocumentOpen::observe(DocumentOpenObserver::class);
        ContractChart::observe(ContractChartObserver::class);
        TepObject::observe(TepObjectObserver::class);
        AccessLetter::observe(AccessLetterObserver::class);
        DesignStatusTzk::observe(DesignStatusTzkObserver::class);
        Teo::observe(TeoObserver::class);
        DocumentDkn::observe(DocumentDknObserver::class);
        Estimate::observe(EstimateObserver::class);
        CategoryFolder::observe(CategoryFolderObserver::class);
        AdditionalAgreement::observe(AdditionalAgreementObserver::class);
        ExpertiseFile::observe(ExpertiseFileObserver::class);
        DesignDocument::observe(DesignDocumentObserver::class);
    }
}
