<?php

namespace App\Console\Commands;

use App\Models\DownloadEvent;
use App\Models\Event;
use App\Models\Registry;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Console\Attribute\AsCommand;

#[AsCommand('app:create-daily-downloads', 'Create daily download analytics by registry')]
class CreateDailyDownloads extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $yesterday = Carbon::yesterday();

        $statistics = Event::whereDate('created_at', $yesterday)->get()->countBy('eventable_id');

        foreach ($statistics as $registryId => $eventsCount) {
            try {
                DownloadEvent::create([
                    'eventable_id' => $registryId,
                    'eventable_type' => Registry::class,
                    'date' => $yesterday->format('Y-m-d'),
                    'count' => $eventsCount,
                ]);
            } catch (\Throwable $th) {
                Log::error($th->getMessage());
            }
        }
    }
}
