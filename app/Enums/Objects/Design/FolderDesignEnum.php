<?php

declare(strict_types=1);

namespace App\Enums\Objects\Design;

enum FolderDesignEnum: string
{
    case ALL_FILES = 'all_files';
    case UNASSIGNED = 'unassigned';
    case REQUIRES_CORRECTION = 'requires_correction';
    case PROJECT_DOCUMENTATION = 'project_documentation';
}
