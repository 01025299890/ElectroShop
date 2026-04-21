<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;
use App\Models\DailyVisits;
use Carbon\Carbon;

class ArchiveVisits extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:archive-visits';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $yesterday = Carbon::yesterday()->format('Y-m-d'); // now()->subDay()->format('Y-m-d');
        $key = 'visits:' . $yesterday;
        $visitCount = Redis::scard($key) ?? 0;
        if ($visitCount > 0) {
            DailyVisits::updateOrCreate(
                ['visit_date' => $yesterday],
                ['visit_count' => $visitCount]
            );
            Redis::del($key);
        }
    }
}
