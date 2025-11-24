<?php

namespace App\Jobs;

use App\Models\DownloadEvent;
use App\Models\Event;
use App\Models\Registry;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RetryRegistryDailyStats implements ShouldQueue
{
    use Queueable;

    private Registry $registry;

    /**
     * Create a new job instance.
     */
    public function __construct(Registry $registry)
    {
        $this->registry = $registry;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $yesterday = Carbon::yesterday();

        $eventsCount = $this->registry->events()
            ->whereDate('created_at', $yesterday)
            ->count();

        DownloadEvent::create([
            'eventable_id' => $this->registry->id,
            'eventable_type' => Registry::class,
            'date' => $yesterday->format('Y-m-d'),
            'count' => $eventsCount,
        ]);
    }
}
