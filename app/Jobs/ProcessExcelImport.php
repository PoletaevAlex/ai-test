<?php

namespace App\Jobs;

use App\Dto\ImportNotificationDto;
use App\Enums\DataBanks\DataBankTypeEnum;
use App\Enums\ExcelImportEnum;
use App\Imports\DataBankImport;
use App\Imports\Objects\CostCardImport;
use App\Imports\Objects\GanttImport;
use App\Imports\TepReferenceBooks\TepReferenceBookImport;
use App\Models\User;
use App\Notifications\ImportCompletedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

class ProcessExcelImport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected string $filePath;
    protected string $typeFile;
    protected User $user;
    protected array $additionalParam;
    /**
     * Create a new job instance.
     */
    public function __construct(User $user, string $typeFile, string $filePath, array $additionalParam = [])
    {
        $this->user = $user;
        $this->typeFile = $typeFile;
        $this->filePath = $filePath;
        $this->additionalParam = $additionalParam;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if (file_exists($this->filePath)) {
            try {
                match ($this->typeFile) {
                    ExcelImportEnum::TEP_REFERENCE_BOOK->value => Excel::import(new TepReferenceBookImport(), $this->filePath),
                    ExcelImportEnum::CUSTOMER->value => Excel::import(new DataBankImport(DataBankTypeEnum::CUSTOMER), $this->filePath),
                    ExcelImportEnum::LOCAL_BODIES->value => Excel::import(new DataBankImport(DataBankTypeEnum::LOCAL_BODIES), $this->filePath),
                    ExcelImportEnum::SUBCONTRACTOR->value => Excel::import(new DataBankImport(DataBankTypeEnum::SUBCONTRACTOR), $this->filePath),
                    ExcelImportEnum::OTHER_CONTACT->value => Excel::import(new DataBankImport(DataBankTypeEnum::OTHER_CONTACT), $this->filePath),
                    ExcelImportEnum::AUCTION_GANTT->value => Excel::import(new GanttImport($this->additionalParam['object_id']), $this->filePath),
                    ExcelImportEnum::COST_CARD->value => Excel::import(new CostCardImport($this->additionalParam['object_id']), $this->filePath)
                };
                $this->user->notify(
                    new ImportCompletedNotification(ImportNotificationDto::from([
                        'success' => true,
                        'message' => __(sprintf('imports/notification.success.%s', $this->typeFile))
                    ]))
                );
            } catch (\Exception $exception) {
                Log::channel('import_excel_error')->info($exception->getMessage());
                $this->user->notify(
                    new ImportCompletedNotification(ImportNotificationDto::from([
                        'success' => false,
                        'message' => __(sprintf('imports/notification.errors.%s', $this->typeFile)) . $exception->getMessage()
                    ]))
                );
            }
            unlink($this->filePath);
        }
    }
}
