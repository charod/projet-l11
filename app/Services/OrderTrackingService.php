<?php

namespace App\Services;

use App\Models\Order;

class OrderTrackingService
{
    public function build(Order $order): array
    {
        $order->loadMissing([
            'shipping.handoverAppointments',
            'transaction',
            'article',
        ]);

        $shipping = $order->shipping;
        $appointments = $shipping?->handoverAppointments ?? collect();

        $acceptedAppointment = $appointments
            ->where('status', 'accepted')
            ->sortByDesc('appointment_at')
            ->first();

        $proposedAppointment = $appointments
            ->where('status', 'proposed')
            ->sortByDesc('appointment_at')
            ->first();

        $currentStep = $this->resolveCurrentStep($order, $shipping, $acceptedAppointment, $proposedAppointment);

        $steps = [
            [
                'number' => 1,
                'key' => 'payment_validated',
                'title' => 'Paiement validé',
                'text' => 'Votre paiement est bien enregistré et sécurisé.',
                'icon' => 'bi-credit-card',
                'state' => $this->resolveStepState(1, $currentStep),
            ],
            [
                'number' => 2,
                'key' => 'seller_confirmation',
                'title' => 'Attente de validation vendeur',
                'text' => 'Le vendeur doit confirmer la remise et proposer un rendez-vous.',
                'icon' => 'bi-person-check',
                'state' => $this->resolveStepState(2, $currentStep),
            ],
            [
                'number' => 3,
                'key' => 'meeting_proposed',
                'title' => 'Proposition de rendez-vous',
                'text' => $proposedAppointment
                    ? 'Une proposition est en attente pour le ' . $proposedAppointment->appointment_at->format('d/m/Y à H:i') . '.'
                    : 'Une date et une heure seront proposées directement dans la discussion.',
                'icon' => 'bi-calendar-event',
                'state' => $this->resolveStepState(3, $currentStep),
            ],
            [
                'number' => 4,
                'key' => 'meeting_confirmed',
                'title' => 'Confirmation du rendez-vous',
                'text' => $acceptedAppointment
                    ? 'Rendez-vous confirmé pour le ' . $acceptedAppointment->appointment_at->format('d/m/Y à H:i') . '.'
                    : 'Vous validerez la proposition du vendeur pour bloquer la rencontre.',
                'icon' => 'bi-check2-square',
                'state' => $this->resolveStepState(4, $currentStep),
            ],
            [
                'number' => 5,
                'key' => 'handover_completed',
                'title' => 'Remise de l’article',
                'text' => 'L’article est remis en main propre et la transaction est finalisée.',
                'icon' => 'bi-box-seam',
                'state' => $this->resolveStepState(5, $currentStep),
            ],
        ];

        return [
            'current_step' => $currentStep,
            'steps' => $steps,
            'accepted_appointment' => $acceptedAppointment,
            'proposed_appointment' => $proposedAppointment,
            'shipping_status' => $shipping?->status,
            'order_status' => $this->extractOrderStatus($order),
        ];
    }

    private function resolveCurrentStep(
        Order $order,
        $shipping,
        $acceptedAppointment,
        $proposedAppointment
    ): int {
        $orderStatus = $this->extractOrderStatus($order);
        $shippingStatus = $shipping?->status;

        if (in_array($orderStatus, ['delivered', 'completed'], true)) {
            return 5;
        }

        if ($acceptedAppointment || $shippingStatus === 'scheduled' || $orderStatus === 'scheduled') {
            return 4;
        }

        if ($proposedAppointment || $shippingStatus === 'scheduled_proposed') {
            return 3;
        }

        if (in_array($orderStatus, ['paid', 'processing'], true)) {
            return 2;
        }

        return 1;
    }

    private function resolveStepState(int $stepNumber, int $currentStep): string
    {
        if ($stepNumber < $currentStep) {
            return 'done';
        }

        if ($stepNumber === $currentStep) {
            return 'current';
        }

        return 'upcoming';
    }

    private function extractOrderStatus(Order $order): ?string
    {
        if (is_object($order->status) && isset($order->status->value)) {
            return $order->status->value;
        }

        return is_string($order->status) ? $order->status : null;
    }
}