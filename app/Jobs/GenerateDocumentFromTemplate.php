<?php

namespace App\Jobs;

use App\Dto\DocumentGenerationDto;
use App\Dto\Objects\Information\GenerateDocumentDto;
use App\Facades\GenerateDocumentFacade;
use App\Models\User;
use App\Notifications\DocumentGenerationCompletedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Spatie\LaravelData\Data;

class GenerateDocumentFromTemplate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected int $documentTemplateId;
    protected int $objectId;
    protected User $user;
    protected Model $model;
    protected string $storagePath;
    protected ?string $name;
    protected ?Data $additionalData;

    public function __construct(
        int $documentTemplateId,
        int $objectId,
        string $storagePath,
        Model $model,
        User $user,
        ?string $name = null,
        ?Data $additionalData = null
    ) {
        $this->documentTemplateId = $documentTemplateId;
        $this->objectId = $objectId;
        $this->model = $model;
        $this->storagePath = $storagePath;
        $this->user = $user;
        $this->name = $name;
        $this->additionalData = $additionalData;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            GenerateDocumentFacade::generate(
                $this->documentTemplateId,
                $this->objectId,
                GenerateDocumentDto::from(
                    [
                        'storagePath' => $this->storagePath,
                        'model' => $this->model,
                    ]
                ),
                $this->name,
                $this->additionalData
            );

            $this->user->notify(
                new DocumentGenerationCompletedNotification(DocumentGenerationDto::from([
                    'success' => true,
                    'message' => __('generated_documents.notification_success')
                ]))
            );
        } catch (\Exception $exception) {
            Log::channel('document_generation_error')->info($exception->getMessage());
            $this->user->notify(
                new DocumentGenerationCompletedNotification(DocumentGenerationDto::from([
                    'success' => false,
                    'message' => __('generated_documents.notification_error') . $exception->getMessage()
                ]))
            );
        }
    }
}
