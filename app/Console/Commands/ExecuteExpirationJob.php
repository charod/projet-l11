<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\CheckDonationRequestsExpiration; // Importer la Job

class ExecuteExpirationJob extends Command
{
    protected $signature = 'job:expire-requests';
    protected $description = 'Manually dispatch the job to check and expire donation requests.';

    public function handle()
    {
        $this->info('Dispatching CheckDonationRequestsExpiration job...');
     CheckDonationRequestsExpiration::dispatchSync(); 

        $this->info('Job finished. Check logs/database for results.');
    }
}