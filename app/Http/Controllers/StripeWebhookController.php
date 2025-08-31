<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Offer; // Si vous gérez le statut de l'offre ici aussi
use App\Models\Article; // Si vous gérez le statut de l'article ici aussi
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;
use Stripe\Exception\SignatureVerificationException;

class StripeWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('stripe-signature');
        $endpointSecret = config('services.stripe.webhook_secret'); // Définissez ceci dans votre .env

        try {
            $event = Webhook::constructEvent(
                $payload, $sigHeader, $endpointSecret
            );
        } catch (SignatureVerificationException $e) {
            // Invalid signature
            Log::error('Stripe Webhook signature verification failed: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid signature'], 403);
        } catch (\UnexpectedValueException $e) {
            // Invalid payload
            Log::error('Stripe Webhook invalid payload: ' . $e->getMessage());
            return response()->json(['error' => 'Invalid payload'], 400);
        }

        switch ($event->type) {
            case 'payment_intent.succeeded':
                $paymentIntent = $event->data->object; // contient un objet Stripe PaymentIntent

                // Utilisez l'ID du PaymentIntent pour trouver votre transaction
                $transaction = Transaction::where('payment_intent_id', $paymentIntent->id)->first();

                if ($transaction) {
                    // Mettre à jour le statut de la transaction à 'paid'
                    $transaction->status = 'paid';
                    $transaction->save();

                    // Optionnel : Mettre à jour l'offre associée si elle existe
                    if ($transaction->offer_id) {
                        $offer = Offer::find($transaction->offer_id);
                        if ($offer && $offer->status !== 'paid') { // Évite de re-modifier si déjà payé
                            $offer->status = 'paid';
                            $offer->save();
                            Log::info("Offer {$offer->id} status updated to 'paid' via webhook.");
                        }
                    }

                    // Optionnel : Mettre à jour le statut de l'article à 'sold'
                    // Faites attention à cet endroit : si vous avez une phase de confirmation
                    // par le vendeur, l'article ne devrait être 'sold' qu'après la confirmation.
                    // Sinon, c'est le bon endroit.
                    if ($transaction->article_id) {
                        $article = Article::find($transaction->article_id);
                        if ($article && $article->status !== 'sold') {
                            $article->status = 'sold';
                            $article->save();
                            Log::info("Article {$article->id} status updated to 'sold' via webhook.");
                        }
                    }

                    Log::info("Transaction {$transaction->id} status updated to 'paid' via webhook.");
                } else {
                    Log::warning("Transaction with Payment Intent ID {$paymentIntent->id} not found in DB.");
                }
                break;

            case 'payment_intent.payment_failed':
                $paymentIntent = $event->data->object;
                $transaction = Transaction::where('payment_intent_id', $paymentIntent->id)->first();
                if ($transaction) {
                    $transaction->status = 'failed'; // Ajoutez un statut 'failed' dans votre migration si besoin
                    $transaction->save();
                    Log::warning("PaymentIntent {$paymentIntent->id} failed. Transaction {$transaction->id} marked as 'failed'.");
                }
                break;

            // Gérez d'autres événements si nécessaire (ex: charge.refunded, etc.)
            default:
                Log::info("Received Stripe webhook event: {$event->type}");
                break;
        }

        return response()->json(['status' => 'success'], 200);
    }
}