<?php

namespace App\Jobs;

use App\Models\Room;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class CheckLowVacancyJob implements ShouldQueue
{
    use Queueable;

    /**
     * Execute the job to monitor low room vacancy and record a warning log.
     */
    public function handle(): void
    {
        $availableCount = Room::query()
            ->where('status', Room::STATUS_AVAILABLE)
            ->count();

        if ($availableCount <= 3) {
            Log::warning('Rumah Singgah: Kamar kosong menipis.', [
                'available_rooms' => $availableCount,
                'checked_at' => now()->toIso8601String(),
            ]);
        }
    }
}
