<?php


return [
    'permission_map' => [
        'r' => 'read',
        'c' => 'create',
        'u' => 'update',
        'd' => 'destroy',
        's' => 'show'
    ],
    /**
     * Для вложенности используется многомерный массив пример objects
     */
    'permissions' => [
        'objects' => [
            'permissions' => 'r,c,u,d',
            'modules' => [
                'information' => [
                    'permissions' => 'r,c,u,d',
                    'modules' => [
                        'dataObject' => 'r,c,u,d',
                        'auctionDocument' => 'r,c,u,d',
                        'designDocumentation' => 'r,c,u,d',
                        'gpr' => 'r,c,u,d',
                        'ird' => 'r,c,u,d',
                        'tep' => 'r,c,u,d',
                        'contractManager' => 'r,c,u,d',
                        'official' => 'r,c,u,d',
                        'parameterTown' => 'r,c,u,d',
                        'documentOpen' => 'r,c,u,d'
                    ]
                ],
                'design' => [
                    'permissions' => 'r,c,u,d',
                    'modules' => [
                        'accessLetter' => 'r,c,u,d',
                        'designStatusTzk' => 'r,c,u,d',
                        'teo' => 'r,c,u,d',
                        'designDocument' => 'r,c,u,d',
                        'documentDkn' => 'r,c,u,d',
                        'estimate' => 'r,c,u,d',
                    ]
                ],
                'expertise' => [
                    'permissions' => 'r,c,u,d',
                    'modules' => [
                        'expertise' => 'r,c,u,d',
                        'expertiseFile' => 'r,c,u,d'
                    ]
                ]
            ]
        ],
        'contractAll' => [
            'permissions' => 'r,c,u,d',
            'modules' => [
                'contracts' => 'r,c,u,d',
                'subcontracts' => 'r,c,u,d'
            ]
        ],
        'dataBanks' => [
            'permissions' => 'r,c,u,d',
            'modules' => [
                'customers' => 'r,c,u,d',
                'localBodies' => 'r,c,u,d',
                'subcontractors' => 'r,c,u,d',
                'otherContacts' => 'r,c,u,d',
            ]
        ],
        'documentTemplates' => 'r,c,u,d',
        'tepReferenceBooks' => 'r,c,u,d',
        'users' => 'r,c,u,d',
        'roles' => 'r,c,u,d',
        'referenceBooks' => [
            'permissions' => 'r,c,u,d',
            'modules' => [
                'ciphers' =>  'r,c,u,d',
                'obstructingFactors' => 'r,c,u,d',
                'causeStops' => 'r,c,u,d',
                'linkPortals' => 'r,u',
                'documentTypes' => 'r,c,u,d',
                'statusTzk' => 'r,c,u,d',
                'statusDesigns' => 'r,c,u,d',
                'statusEstimates' => 'r,c,u,d',
                'statusFiles' => 'r,c,u,d',
                'systems' => 'r,c,u,d',
                'statusStartJobs' => 'r,c,u,d',
                'documentOpenObjects' => 'r,c,u,d'
            ]
        ]
    ],

    'roles' => [
        \App\Enums\Roles\RoleNameEnum::ADMIN->value => 'all',
    ]
];
