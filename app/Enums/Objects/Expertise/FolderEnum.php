<?php
declare(strict_types=1);

namespace App\Enums\Objects\Expertise;

enum FolderEnum: string
{
    case ALL_FILES = 'all_files';
    case UNASSIGNED = 'unassigned';
    case REQUIRES_CORRECTION = 'requires_correction';
    case PROJECT_DOCUMENTATION = 'project_documentation';
    case ESTIMATES_FOR_PIR='estimates_for_pir';
    case ENGENIRING_RESEARCH_RESULT = 'engeniring_research_result';
}