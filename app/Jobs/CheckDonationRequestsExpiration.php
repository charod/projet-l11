<?php

namespace App\Jobs;

use App\Models\DonationReservationsRequest;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CheckDonationRequestsExpiration implements ShouldQueue
{
    use Queueable;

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
    public function handle(): void
    {
       DonationReservationsRequest::where('status', 'pending')
            ->where('requested_at', '<', now()->subHours(24))
            ->each(fn ($request) => $request->expireRequest());
    DonationReservationsRequest::where('status', 'accepted')
            ->where('accepted_at', '<', now()->subHours(24)) 
            ->each(fn ($request) => $request->expireRequest());
    }
}
