<?php

namespace App\Jobs;

use App\Dto\Objects\Design\TeoReminderNotificationDto;
use App\Notifications\TeoDeadlineReminderNotification;
use App\Repositories\Objects\Design\TeoRepositoryInterface;
use App\Repositories\Users\UserRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendTeoDeadlineReminders implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        //
    }

    public function handle(
        UserRepositoryInterface $userRepository,
        TeoRepositoryInterface $teoRepository
    ): void {
        try {
            $usersToNotify = $userRepository->getUserRemindersByPermission('teo_read');
            if ($usersToNotify->isEmpty()) {
                Log::channel('teo_reminding_error')->info('No users with permission found');
                return;
            }

            $maxDays = $usersToNotify->max('notification_days');
            if (!$maxDays) {
                Log::channel('teo_reminding_error')->info('No valid notification days found');
                return;
            }

            $relevantTeos = $teoRepository->getTeoDeadlinesBeettwen(
                Carbon::now()->startOfDay(),
                Carbon::now()->addDays($maxDays)->endOfDay()
            );
            if ($relevantTeos->isEmpty()) {
                Log::channel('teo_reminding_error')->info('No TEO deadlines found in range');
                return;
            }

            /** @var \App\Models\User $user */
            foreach ($usersToNotify as $user) {
                $targetDate = Carbon::now()->addDays((int) $user->notification_days)->toDateString();

                $teosForUser = $relevantTeos->filter(
                    fn($teo) => Carbon::parse($teo->deadline)->toDateString() === $targetDate &&
                    $teo->object_id === $user->object_id
                );
                if ($teosForUser->isEmpty()) {
                    continue;
                }

                /** @var \App\Models\Objects\Design\Teo $teo */
                foreach ($teosForUser as $teo) {
                    $user->notify(new TeoDeadlineReminderNotification(
                        TeoReminderNotificationDto::from([
                            'success' => true,
                            'message' => __('teo_reminder.notification', [
                                'subject' => $teo->subject,
                                'deadline' => Carbon::parse($teo->deadline)->format('d.m.Y'),
                                'number' => $teo->number,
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
