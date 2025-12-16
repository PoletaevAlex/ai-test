<?php

use App\Enums\DataBanks\DataBankTypeEnum;
use App\Enums\Objects\GprEnum;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BreadcrumbController;
use App\Http\Controllers\Contracts\ContractController;
use App\Http\Controllers\DataBanks\CustomerController;
use App\Http\Controllers\DataBanks\DataBankController;
use App\Http\Controllers\DataBanks\LocalBodyController;
use App\Http\Controllers\DataBanks\OtherContactController;
use App\Http\Controllers\DataBanks\SubcontractorController;
use App\Http\Controllers\DocumentTemplates\DocumentTemplateController;
use App\Http\Controllers\DownloadFileController;
use App\Http\Controllers\Enums\EnumController;
use App\Http\Controllers\Folders\CategoryFolderController;
use App\Http\Controllers\Notifications\NotificationController;
use App\Http\Controllers\Objects\DataTemplateController;
use App\Http\Controllers\Objects\Design\AccessLetterController;
use App\Http\Controllers\Objects\Design\DesignDocumentController;
use App\Http\Controllers\Objects\Design\DesignStatusTzkController;
use App\Http\Controllers\Objects\Design\PhotoReportController;
use App\Http\Controllers\Objects\Design\DocumentDknController;
use App\Http\Controllers\Objects\Design\EstimateController;
use App\Http\Controllers\Objects\Design\TeoController;
use App\Http\Controllers\Objects\Expertise\AdditionalAgreementController;
use App\Http\Controllers\Objects\Expertise\ExpertAppointmentController;
use App\Http\Controllers\Objects\Expertise\ExpertController;
use App\Http\Controllers\Objects\Expertise\ExpertiseFileController;
use App\Http\Controllers\Objects\Expertise\ExpertiseInfoController;
use App\Http\Controllers\Objects\Information\AuctionDocumentController;
use App\Http\Controllers\Objects\Information\ContractManagerController;
use App\Http\Controllers\Objects\Information\DesignDocumentationController;
use App\Http\Controllers\Objects\Information\DocumentOpenController;
use App\Http\Controllers\Objects\Information\Gpr\ContractChartController;
use App\Http\Controllers\Objects\Information\Gpr\GanttController;
use App\Http\Controllers\Objects\Information\IrdController;
use App\Http\Controllers\Objects\Information\OfficialController;
use App\Http\Controllers\Objects\Information\ParameterTownController;
use App\Http\Controllers\Objects\Information\TepController;
use App\Http\Controllers\Objects\ObjectController;
use App\Http\Controllers\ReferenceBooks\CauseStopController;
use App\Http\Controllers\ReferenceBooks\CipherController;
use App\Http\Controllers\ReferenceBooks\DocumentOpenObjectController;
use App\Http\Controllers\ReferenceBooks\DocumentTypeController;
use App\Http\Controllers\ReferenceBooks\LinkPortalController;
use App\Http\Controllers\ReferenceBooks\ObstructingFactorController;
use App\Http\Controllers\ReferenceBooks\StatusDesignController;
use App\Http\Controllers\ReferenceBooks\StatusEstimateController;
use App\Http\Controllers\ReferenceBooks\StatusFileController;
use App\Http\Controllers\ReferenceBooks\StatusStartJobController;
use App\Http\Controllers\ReferenceBooks\StatusTzkController;
use App\Http\Controllers\ReferenceBooks\SystemController;
use App\Http\Controllers\Roles\RoleController;
use App\Http\Controllers\Settings\SettingController;
use App\Http\Controllers\Settings\SettingTableController;
use App\Http\Controllers\Settings\TabViewController;
use App\Http\Controllers\TepReferenceBooks\TepReferenceBookController;
use App\Http\Controllers\Users\DocumentUserController;
use App\Http\Controllers\Users\UserController;
use App\Models\Objects\Design\DesignStatusTzk;
use Illuminate\Support\Facades\Route;

Route::get('/get-enums', [EnumController::class, 'getEnums']);

Route::group(['middleware' => 'auth:api'], function () {
    Route::get('get-file/{disk}/{path}', [DownloadFileController::class, 'fileDisk'])->name('href_document')
        ->where('path', '.*');
    Route::post('/logout', [LoginController::class, 'logout']);
    Route::get('/user', [UserController::class, 'user']);
    Route::get('/get-tabs', [TabViewController::class, 'getTabs']);
    Route::post('/save-tabs', [TabViewController::class, 'saveTabs']);
    Route::get('/breadcrumb/get-title/{model}/{id}', [BreadcrumbController::class, 'getTitle'])->name('get_breadcrumb');

    Route::resource('settings', SettingController::class)->only(['store', 'create']);

    Route::prefix('notifications')->controller(NotificationController::class)
        ->group(function () {
            Route::post('/datatable', 'datatable');
            Route::put('{notification}/mark-as-read', 'markAsRead');
            Route::get('/count', 'getCount');
            Route::get('/latest', 'latest');
        });

    Route::prefix('setting-tables')->controller(SettingTableController::class)->group(function () {
        Route::get('{user}/visible-columns', 'visibleColumns');
        Route::post('{user}/store-by-user', 'storeByUser');
    });

    Route::prefix('data-template/{type}')->controller(DataTemplateController::class)
        ->group(function () {
            Route::get('search', 'search');
            Route::resource('/', DataTemplateController::class)
                ->parameters([
                    '' => 'data_template'
                ]);
        });

    Route::prefix('category-folder/{type}')
        ->controller(CategoryFolderController::class)
        ->group(function () {
            Route::get('{object_model?}', 'list');
            Route::post('move/{object_model?}', 'move');
            Route::resource('/', CategoryFolderController::class)
                ->parameters([
                    '' => 'category_folder'
                ]);
        });

    Route::prefix('objects')->controller(ObjectController::class)
        ->group(function () {
            Route::get('list', 'list');
            Route::get('{object_model}/get-data-bank-data', 'getDataBankData');
            Route::put('{object_model}/update-data-bank', 'updateDataBank');
            Route::get('{object_model}/get-design-data-bank-data', 'getDesignDataBankData');
            Route::put('{object_model}/update-design-data-bank', 'updateDesignDataBank');
            Route::get('{object_model}/get-cost-card', 'getCostCard');
            Route::put('{object_model}/update-cost-card', 'updateCostCard');
            Route::delete('{object_model}/destroy-cost-card', 'destroyCostCard');
            Route::get('{object_model}/user-data', 'getUserData');
            Route::put('{object_model}/user-data', 'updateUserData');
            Route::put('{object_model}/update-parameter-town', 'updateParameterTown');
            Route::resource('/', ObjectController::class)->parameters([
                '' => 'object_model'
            ]);



            Route::prefix('expertise/{object_model}')
                ->group(function () {
                    Route::prefix('info')->controller(ExpertiseInfoController::class)
                        ->group(function () {
                           Route::get('/', 'show');
                           Route::get('/delete-file', 'deleteFile');
                           Route::get('/generate-file/{document_template}', 'generateFile');
                           Route::post('/', 'save');
                    });
                    Route::prefix('files')->controller(ExpertiseFileController::class)
                        ->group(function () {
                            Route::get('/get-expertise-notification-days', 'getExpertiseNotificationDays');
                            Route::put('{expertise_file}/update-table', [ExpertiseFileController::class, 'updateFromTable']);
                            Route::post('/update-date-close', 'updateDateClose');
                            Route::post('/datatable', 'datatable');
                            Route::post('/download-multiple', 'downloadMultipleFiles');
                            Route::resource('/', ExpertiseFileController::class)
                                ->only(['store', 'update', 'destroy'])
                                ->parameters([
                                    '' => 'expertise_file'
                                ]);
                        });
                    Route::prefix('expert-appointment')->controller(ExpertAppointmentController::class)
                        ->group(function () {
                            Route::post('/datatable', 'datatable');
                            Route::resource('/', ExpertAppointmentController::class)
                                ->only(['store', 'destroy'])
                                ->parameters([
                                    '' => 'expert_appointment'
                                ]);
                    });

                    Route::prefix('experts')->controller(ExpertController::class)
                        ->group(function () {
                            Route::get('search', 'search');
                            Route::get('list', 'list');
                            Route::post('/', 'store');
                            Route::put('{expert}', 'update');
                            Route::delete('{expert}', 'destroy');
                        });

                    Route::prefix('additional-agreements')->controller(AdditionalAgreementController::class)
                        ->group(function () {
                            Route::post('/datatable', 'datatable');
                            Route::post('/download-multiple', 'downloadMultipleFiles');
                            Route::resource('/', AdditionalAgreementController::class)
                                ->only(['store', 'update', 'destroy'])
                                ->parameters([
                                    '' => 'additional_agreement'
                                ]);
                        });
                });

            Route::prefix('design/{object_model}')->group(function () {

                Route::prefix('access-letter')->controller(AccessLetterController::class)
                    ->group(function () {
                        Route::post('/datatable', 'datatable');
                        Route::post('/download-multiple', 'downloadMultipleFiles');
                        Route::resource('/', AccessLetterController::class)
                            ->only(['store', 'update', 'destroy'])
                            ->parameters([
                                '' => 'access_letter'
                            ]);
                    });

                Route::prefix('status-tzk')->controller(DesignStatusTzkController::class)
                    ->group(function () {
                        Route::post('/datatable/{draft}', 'datatable');
                        Route::post('/download-multiple', 'downloadMultipleFiles');
                        Route::put('{design_status_tzk}/update-table', [DesignStatusTzkController::class, 'updateFromTable']);
                        Route::get('{design_status_tzk}/move', [DesignStatusTzkController::class, 'move']);
                        Route::resource('/', DesignStatusTzkController::class)
                            ->only(['store', 'update', 'destroy'])
                            ->parameters([
                                '' => 'design_status_tzk'
                            ]);
                    });

                Route::prefix('photo-report')->controller(PhotoReportController::class)
                    ->group(function () {
                        Route::get('/get-photos', 'getPhotos');
                        Route::post('/download-all', 'dowloadAll');
                        Route::resource('/', PhotoReportController::class)
                            ->only(['store', 'destroy'])
                            ->parameters([
                                '' => 'photo-report'
                        ]);
                    });
                Route::prefix('design-document')->controller(DesignDocumentController::class)
                    ->group(function () {
                        Route::post('/datatable/{draft}', 'datatable');

                        Route::put('{design_document}/update-table', [DesignDocumentController::class, 'updateFromTable']);
                        Route::get('{design_document}/move', [DesignDocumentController::class, 'move']);
                        Route::resource('/', DesignDocumentController::class)
                            ->only(['store', 'update', 'destroy'])
                            ->parameters([
                                '' => 'design_document'
                            ]);
                    });

                Route::prefix('document-dkn')->controller(DocumentDknController::class)
                    ->group(function () {
                        Route::post('/datatable/{draft}', 'datatable');
                        Route::put('{document_dkn}/update-table', [DocumentDknController::class, 'updateFromTable']);
                        Route::get('{document_dkn}/move', [DocumentDknController::class, 'move']);
                        Route::resource('/', DocumentDknController::class)
                            ->only(['store', 'update', 'destroy'])
                            ->parameters([
                                '' => 'document_dkn'
                            ]);
                    });

                Route::prefix('estimate')->controller(EstimateController::class)
                    ->group(function () {
                        Route::post('/datatable/{draft}', 'datatable');
                        Route::put('{estimate}/update-table', [EstimateController::class, 'updateFromTable']);
                        Route::get('{estimate}/move', [EstimateController::class, 'move']);
                        Route::resource('/', EstimateController::class)
                            ->only(['store', 'update', 'destroy'])
                            ->parameters([
                                '' => 'estimate'
                            ]);
                    });

                Route::prefix('teo')->controller(TeoController::class)
                    ->group(function () {
                    Route::post('/datatable', 'datatable');
                    Route::post('/download-multiple', 'downloadMultipleFiles');
                    Route::put('/user-reminder', 'updateUserReminder');
                    Route::put('{teo}/update-status', 'updateStatus');
                    Route::resource('/', TeoController::class)
                        ->only(['store', 'destroy'])
                        ->parameters([
                            '' => 'teo'
                        ]);
                });
            });


            Route::prefix('gpr/{object_model}/{type}/list')->controller(GanttController::class)
                ->group(function () {
                    Route::get('section', 'listSection');
                    Route::get('bar', 'listBar');
                    Route::put('{id}/save-date', 'saveDate');
                });

            Route::prefix(sprintf('gpr/{object_model}/%s', GprEnum::CONTRACT->value))->controller(ContractChartController::class)
                ->group(function () {
                    Route::resource('/', ContractChartController::class)
                        ->only(['store', 'update', 'destroy'])
                        ->parameters([
                            '' => 'contract_chart'
                        ]);
                });

            Route::prefix('document-open/{object_model}')->controller(DocumentOpenController::class)
                ->group(function () {
                    Route::post('/datatable', 'datatable');
                    Route::post('/download-multiple', 'downloadMultipleFiles');
                    Route::resource('/', DocumentOpenController::class)
                        ->only(['store', 'update', 'destroy'])
                        ->parameters([
                            '' => 'document_open'
                        ]);
                });

            Route::prefix('parameter-town/{object_model}')->controller(ParameterTownController::class)
                ->group(function () {
                    Route::post('/datatable', 'datatable');
                    Route::post('/download-multiple', 'downloadMultipleFiles');
                    Route::resource('/', ParameterTownController::class)
                        ->only(['store', 'destroy', 'update'])
                        ->parameters([
                            '' => 'parameter_town'
                        ]);
                });
            Route::prefix('official/{object_model}')->controller(OfficialController::class)
                ->group(function () {
                    Route::post('/datatable', 'datatable');
                    Route::post('store-file/{official}', 'storeFile');
                    Route::DELETE('{official}/delete-file/{id}', 'deleteFile');
                    Route::resource('/', OfficialController::class)
                        ->only(['store', 'destroy'])
                        ->parameters([
                            '' => 'official'
                        ]);
                });
            Route::prefix('contract-manager/{object_model}')->controller(ContractManagerController::class)
                ->group(function () {
                    Route::post('/datatable', 'datatable');
                    Route::post('store-file/{contract_manager}', 'storeFile');
                    Route::DELETE('{contract_manager}/delete-file/{id}', 'deleteFile');
                    Route::resource('/', ContractManagerController::class)
                        ->only(['store', 'destroy', 'update'])
                        ->parameters([
                            '' => 'contract_manager'
                        ]);
                });
            Route::prefix('design-documentations/{object_model}')->controller(DesignDocumentationController::class)
                ->group(function () {
                    Route::get('list', 'list');
                    Route::post('/', 'store');
                    Route::get('{data_template}/insert-template', 'insertTemplate');
                    Route::put('{design_documentation}', 'update');
                    Route::delete('{design_documentation}', 'destroy');
                });
            Route::prefix('auction-documents/{object_model}')->controller(AuctionDocumentController::class)
                ->group(function () {
                    Route::post('/download-multiple', 'downloadMultipleFiles');
                    Route::post('/datatable', 'datatable');
                    Route::post('{auction_document}/upload-file', 'uploadFile');
                    Route::get('{data_template}/insert-template', 'insertTemplate');
                    Route::get('search', 'search');
                    Route::resource('/', AuctionDocumentController::class)
                        ->except(['index', 'show', 'edit'])
                        ->parameters([
                            '' => 'auction_document'
                        ]);
                });
            Route::prefix('ird/{object_model}')->controller(IrdController::class)
                ->group(function () {
                    Route::post('{ird}/upload-file', 'uploadFile');
                    Route::post('/download-multiple', 'downloadMultipleFiles');
                    Route::post('/datatable', 'datatable');
                    Route::resource('/', IrdController::class)
                        ->except(['index', 'show', 'edit', 'create'])
                        ->parameters([
                            '' => 'ird'
                        ]);
                });
            Route::prefix('tep/{object_model}')->controller(TepController::class)
                ->group(function () {
                    Route::post('/datatable', 'datatable');
                    Route::delete('/{tep_object}/delete-parameter/{parameter}', 'deleteParameter');
                    Route::resource('/', TepController::class)
                        ->parameters([
                            '' => 'tep_object'
                        ]);
                });
        });

    Route::prefix('contracts/{contract_type}')->controller(ContractController::class)
        ->group(function () {
            Route::post('/download-multiple', 'downloadMultipleFiles');
            Route::post('/datatable', 'datatable');
            Route::get('search', 'search');
            Route::resource('/', ContractController::class)
                ->except(['index', 'show', 'create', 'edit'])
                ->parameters([
                    '' => 'contract'
                ]);
        });

    Route::prefix('data-banks')->group(function () {
        Route::get('all/search', [DataBankController::class, 'search']);
        Route::get('all/search-with-data', [DataBankController::class, 'searchWithData']);
        Route::prefix('{data_bank}')->controller(DataBankController::class)
            ->group(function () {
                Route::post('/store-file', 'storeFile');
                Route::DELETE('/delete-file/{id}', 'deleteFile');
            });
        Route::prefix(DataBankTypeEnum::CUSTOMER->value)
            ->controller(CustomerController::class)
            ->group(function () {
                Route::post('/datatable', 'datatable');
                Route::get('search', 'search');
                Route::post('/import', 'import');
                Route::resource('/', CustomerController::class)
                    ->except(['index', 'show', 'create', 'edit'])
                    ->parameters([
                        '' => 'customer'
                    ]);
            });
        Route::prefix(DataBankTypeEnum::LOCAL_BODIES->value)
            ->controller(LocalBodyController::class)
            ->group(function () {
                Route::post('/datatable', 'datatable');
                Route::get('search', 'search');
                Route::post('/import', 'import');
                Route::resource('/', LocalBodyController::class)
                    ->except(['index', 'show', 'create', 'edit'])
                    ->parameters([
                        '' => 'local_body'
                    ]);
            });
        Route::prefix(DataBankTypeEnum::SUBCONTRACTOR->value)
            ->controller(SubcontractorController::class)
            ->group(function () {
                Route::post('/datatable', 'datatable');
                Route::get('search', 'search');
                Route::post('/import', 'import');
                Route::resource('/', SubcontractorController::class)
                    ->except(['index', 'show', 'create', 'edit'])
                    ->parameters([
                        '' => 'subcontractor'
                    ]);
            });
        Route::prefix(DataBankTypeEnum::OTHER_CONTACT->value)
            ->controller(OtherContactController::class)
            ->group(function () {
                Route::post('/datatable', 'datatable');
                Route::get('search', 'search');
                Route::post('/import', 'import');
                Route::resource('/', OtherContactController::class)
                    ->except(['index', 'show', 'create', 'edit'])
                    ->parameters([
                        '' => 'other_contact'
                    ]);
            });
    });


    Route::prefix('document-templates')->controller(DocumentTemplateController::class)->group(function () {
        Route::post('download-multiple', 'downloadMultipleFiles');
        Route::post('/datatable', 'datatable');
        Route::get('search', 'search');
        Route::get('/get-placeholders', 'getPlaceholders');
        Route::resource('/', DocumentTemplateController::class)
            ->except(['index', 'show'])
            ->parameters([
                '' => 'document_template'
            ]);
    });

    Route::prefix('users')->controller(UserController::class)->group(function () {
        Route::prefix('/documents/{user}')->controller(DocumentUserController::class)->group(function () {
            Route::post('/store-file', 'storeFile');
            Route::post('/lists', 'lists');
            Route::delete('/{document_user}/delete-file/{id}', 'deleteFile');
            Route::resource('/', DocumentUserController::class)
                ->except(['index', 'show', 'create'])
                ->parameters([
                    'user' => 'user',
                    '' => 'document_user'
                ]);
        });
        Route::post('/datatable', 'datatable');
        Route::get('search', 'search');
        Route::resource('/', UserController::class)
            ->except(['index', 'show', 'create'])
            ->parameters([
                '' => 'user'
            ]);
    });

    Route::prefix('roles')->controller(RoleController::class)->group(function () {
        Route::get('search', 'search');
        Route::post('/datatable', 'datatable');
        Route::resource('/', RoleController::class)
            ->except(['index', 'show'])
            ->parameters([
                '' => 'role'
            ]);
    });

    Route::prefix('tep-reference-books')->controller(TepReferenceBookController::class)->group(function () {
        Route::get('search', 'search');
        Route::post('/datatable', 'datatable');
        Route::post('/import', 'import');
        Route::delete('/{tep_reference_book}/delete-parameter/{parameter}', 'deleteParameter');
        Route::resource('/', TepReferenceBookController::class)
            ->except(['index', 'show', 'create'])
            ->parameters([
                '' => 'tep_reference_book'
            ]);
    });

    Route::prefix('reference-books')->group(function () {
        Route::prefix('ciphers')->controller(CipherController::class)->group(function () {
            Route::get('search', 'search');
            Route::post('/datatable', 'datatable');
            Route::resource('/', CipherController::class)
                ->except(['index', 'show', 'create', 'edit'])
                ->parameters([
                    '' => 'cipher'
                ]);
        });
        Route::prefix('obstructing-factors')->controller(ObstructingFactorController::class)->group(function () {
            Route::get('search', 'search');
            Route::post('/datatable', 'datatable');
            Route::resource('/', ObstructingFactorController::class)
                ->except(['index', 'show', 'create', 'edit'])
                ->parameters([
                    '' => 'obstructing_factor'
                ]);
        });
        Route::prefix('cause-stops')->controller(CauseStopController::class)->group(function () {
            Route::get('search', 'search');
            Route::post('/datatable', 'datatable');
            Route::resource('/', CauseStopController::class)
                ->except(['index', 'show', 'create', 'edit'])
                ->parameters([
                    '' => 'cause_stop'
                ]);
        });

        Route::prefix('link-portals')->controller(LinkPortalController::class)->group(function () {
            Route::get('search', 'search');
            Route::post('/datatable', 'datatable');
            Route::resource('/', LinkPortalController::class)
                ->except(['index', 'show', 'create', 'edit'])
                ->parameters([
                    '' => 'link_portal'
                ]);
        });
        Route::prefix('document-types')->controller(DocumentTypeController::class)->group(function () {
            Route::get('search', 'search');
            Route::post('/datatable', 'datatable');
            Route::resource('/', DocumentTypeController::class)
                ->except(['index', 'show', 'create', 'edit'])
                ->parameters([
                    '' => 'document_type'
                ]);
        });

        Route::prefix('status-tzk')->controller(StatusTzkController::class)->group(function () {
            Route::get('search', 'search');
            Route::post('/datatable', 'datatable');
            Route::resource('/', StatusTzkController::class)
                ->except(['index', 'show', 'create', 'edit'])
                ->parameters([
                    '' => 'status_tzk'
                ]);
        });

        Route::prefix('status-designs')->controller(StatusDesignController::class)->group(function () {
            Route::get('search', 'search');
            Route::post('/datatable', 'datatable');
            Route::resource('/', StatusDesignController::class)
                ->except(['index', 'show', 'create', 'edit'])
                ->parameters([
                    '' => 'status_design'
                ]);
        });

        Route::prefix('status-estimates')->controller(StatusEstimateController::class)->group(function () {
            Route::get('search', 'search');
            Route::post('/datatable', 'datatable');
            Route::resource('/', StatusEstimateController::class)
                ->except(['index', 'show', 'create', 'edit'])
                ->parameters([
                    '' => 'status_estimate'
                ]);
        });

        Route::prefix('status-files')->controller(StatusFileController::class)->group(function () {
            Route::get('search', 'search');
            Route::post('/datatable', 'datatable');
            Route::resource('/', StatusFileController::class)
                ->except(['index', 'show', 'create', 'edit'])
                ->parameters([
                    '' => 'status_file'
                ]);
        });

        Route::prefix('systems')->controller(SystemController::class)->group(function () {
            Route::get('search', 'search');
            Route::post('/datatable', 'datatable');
            Route::resource('/', SystemController::class)
                ->except(['index', 'show', 'create', 'edit'])
                ->parameters([
                    '' => 'system'
                ]);
        });

        Route::prefix('status-start-jobs')->controller(StatusStartJobController::class)->group(function () {
            Route::get('search', 'search');
            Route::post('/datatable', 'datatable');
            Route::resource('/', StatusStartJobController::class)
                ->except(['index', 'show', 'create', 'edit'])
                ->parameters([
                    '' => 'status_start_job'
                ]);
        });

        Route::prefix('document-open-objects')->controller(DocumentOpenObjectController::class)->group(function () {
            Route::get('search', 'search');
            Route::post('/datatable', 'datatable');
            Route::resource('/', DocumentOpenObjectController::class)
                ->except(['index', 'show', 'create', 'edit'])
                ->parameters([
                    '' => 'document_open_object'
                ]);
        });


    });
});

Route::group(['middleware' => 'guest:api'], function () {
    Route::post('login', [LoginController::class, 'login']);
});

