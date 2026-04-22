<?php

namespace App\Console\Commands;

use App\Services\NoticeService;
use Illuminate\Console\Command;

class ExpireNotices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notices:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark notices as expired when their expiry date has passed';

    /**
     * Execute the console command.
     */
    public function handle(NoticeService $service): int
    {
        $count = $service->expireOldNotices();
        $this->info("Expired {$count} notice(s).");
        return Command::SUCCESS;
    }
}
