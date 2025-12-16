<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\Settings\SettingValueEnum;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Str;

class DownloadFileController extends Controller
{
    public function fileDisk(string $disk, string $path): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        if (!Storage::disk($disk)->exists($path)) {
            abort(404);
        }
        return Storage::disk($disk)->response($path);
    }
}
