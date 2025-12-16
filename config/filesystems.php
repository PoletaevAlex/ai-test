<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Here you may specify the default filesystem disk that should be used
    | by the framework. The "local" disk, as well as a variety of cloud
    | based disks are available to your application for file storage.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'local'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Below you may configure as many filesystem disks as necessary, and you
    | may even configure multiple disks for the same driver. Examples for
    | most supported storage drivers are configured here for reference.
    |
    | Supported Drivers: "local", "ftp", "sftp", "s3"
    |
    */

    'disks' => [

        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ],

        'media' => [
            'driver' => 'local',
            'root'   => storage_path('app/media'),
        ],

        'files' => [
            'driver' => 'local',
            'root'   => storage_path('app/files'),
        ],

        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL').'/storage',
            'visibility' => 'public',
            'throw' => false,
        ],

        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
        ],

        'users' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/users'),
        ],
        'document_templates' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/documentTemplates'),
        ],
        \App\Enums\DataBanks\DataBankTypeEnum::CUSTOMER->value => [
            'driver' => 'local',
            'root' => storage_path('app/documents/customers'),
        ],
        \App\Enums\DataBanks\DataBankTypeEnum::LOCAL_BODIES->value => [
            'driver' => 'local',
            'root' => storage_path('app/documents/localBodies'),
        ],
        \App\Enums\Contracts\ContractTypeEnum::CONTRACT->value => [
            'driver' => 'local',
            'root' => storage_path('app/documents/contracts'),
        ],
        \App\Enums\Contracts\ContractTypeEnum::SUBCONTRACT->value => [
            'driver' => 'local',
            'root' => storage_path('app/documents/subcontracts'),
        ],
        'auction_documents' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/auction_documents'),
        ],
        'ird_documents' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/ird_documents'),
        ],
        'contract_manager' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/contract_manager'),
        ],
        'official' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/official'),
        ],
        'objects' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/objects'),
        ],
        'parameter_town' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/parameter_town'),
        ],
        'document_open' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/document_open'),
        ],
        'access_letter' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/access_letter'),
        ],
        'design_status_tzk' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/design_status_tzk'),
        ],
        'photo_report' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/photo_report'),
        ],
        'document_dkn' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/document_dkn'),
        ],
        'teo' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/teo'),
        ],
        'estimate' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/estimate'),
        ],
        'expertise_info' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/expertise_info'),
        ],
        'additional_agreement' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/additional_agreement'),
        ],
        'expertise_file' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/expertise_file'),
        ],
        'design_document' => [
            'driver' => 'local',
            'root' => storage_path('app/documents/design_document'),
        ]
    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Here you may configure the symbolic links that will be created when the
    | `storage:link` Artisan command is executed. The array keys should be
    | the locations of the links and the values should be their targets.
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
