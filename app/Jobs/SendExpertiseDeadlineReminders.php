<?php

namespace App\Jobs;

use App\Dto\Objects\Expertise\ExpertiseFileReminderNotificationDto;
use App\Notifications\ExpertiseFileDeadlineReminderNotification;
use App\Repositories\Objects\Expertise\ExpertiseFileRepositoryInterface;
use App\Repositories\Users\UserRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendExpertiseDeadlineReminders implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
     public function handle(
        UserRepositoryInterface $userRepository,
        ExpertiseFileRepositoryInterface $expertiseFileRepository
    ): void {
        try {
            $usersToNotify = $userRepository->getExpertiseRemindersByPermission('expertiseFile_read');
            if ($usersToNotify->isEmpty()) {
                Log::channel('teo_reminding_error')->info('No users with permission found');
                return;
            }

            $maxDays = $usersToNotify->max('notification_days');
            if (!$maxDays) {
                Log::channel('teo_reminding_error')->info('No valid notification days found');
                return;
            }

            $relevantExpertiseFiles = $expertiseFileRepository->getExpertiseFileDeadlinesBeettwen(
                Carbon::now()->startOfDay(),
                Carbon::now()->addDays($maxDays)->endOfDay()
            );
            if ($relevantExpertiseFiles->isEmpty()) {
                Log::channel('teo_reminding_error')->info('No TEO deadlines found in range');
                return;
            }

            /** @var \App\Models\User $user */
            foreach ($usersToNotify as $user) {
                $targetDate = Carbon::now()->addDays((int) $user->notification_days)->toDateString();

                $expertiseFilesForUser = $relevantExpertiseFiles->filter(
                    fn($expertiseFile) => Carbon::parse($expertiseFile->date_close)->toDateString() === $targetDate &&
                    $expertiseFile->object_id === $user->object_id
                );
                if ($expertiseFilesForUser->isEmpty()) {
                    continue;
                }

                /** @var \App\Models\Objects\Expertise\ExpertiseFile $expertiseFile */
                foreach ($expertiseFilesForUser as $expertiseFile) {
                    $user->notify(new ExpertiseFileDeadlineReminderNotification(
                        ExpertiseFileReminderNotificationDto::from([
                            'success' => true,
                            'message' => __('expertise_reminder.notification', [
                                'subject' => $expertiseFile->subject,
                                'date_close' => Carbon::parse($expertiseFile->date_close)->format('d.m.Y'),
                                'folder' => $expertiseFile->folder_name,
                                'name' => pathinfo($expertiseFile->file_name, PATHINFO_FILENAME),
                            ]),
                        ])
                    ));
                }
            }
        } catch (\Throwable $e) {
            Log::channel('teo_reminding_error')->error('Job failed', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }
}
