<?php

namespace App\Jobs;

use App\Models\DonationReservationsRequest;
use App\Notifications\DonationReservationReminderNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendDonationReservationReminder implements ShouldQueue
{
    use Queueable, InteractsWithQueue, SerializesModels;

    public function handle(): void
    {
        $requests = DonationReservationsRequest::where('status', 'pending')
            ->whereNotNull('requested_at')
            ->whereNull('reminder_sent_at')
            ->where('requested_at', '<=', now()->subHours(12))
            ->with(['donation.user', 'user'])
            ->get();

        foreach ($requests as $reservationRequest) {
            $owner = $reservationRequest->donation?->user;

            if (!$owner) {
                continue;
            }

            $owner->notify(new DonationReservationReminderNotification($reservationRequest));

            $reservationRequest->update([
                'reminder_sent_at' => now(),
            ]);

            Log::info('Rappel 12h envoyé pour demande de don.', [
                'request_id' => $reservationRequest->id,
                'donation_id' => $reservationRequest->donation_id,
                'owner_id' => $owner->id,
            ]);
        }
    }
}
