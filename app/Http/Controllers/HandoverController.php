<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\HandoverAppointment;
use App\Models\Order;
use App\Models\Shipping;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

// Assurez-vous d'importer vos notifications
use App\Notifications\HandoverDateAccepted;
use App\Notifications\HandoverNewDateProposed;

class HandoverController extends Controller
{
    /**
     * Affiche le formulaire pour que l'acheteur réponde à une proposition.
     */
    public function showResponseForm(HandoverAppointment $appointment)
    {
        // 1. Vérification de l'autorisation : L'utilisateur doit être l'acheteur.
        $buyerId = $appointment->shipping->order->user_id;
        
        if (Auth::id() !== $buyerId) {
            abort(403, 'Vous n\'êtes pas autorisé à répondre à ce rendez-vous.');
        }

        // 2. Vérification du statut : Seuls les créneaux 'proposed' sont répondables
        if ($appointment->status !== 'proposed') {
            // Rediriger vers un tableau de bord avec un message
            return redirect()->route('user.purchases')->with('error', "Ce créneau a déjà été traité (statut: {$appointment->status}).");
        }

        // Charger l'article associé
        $article = $appointment->shipping->order->article;
        
        return view('shippings.handover.respond_form', compact('appointment', 'article'));
    }

    /**
     * Traite l'acceptation d'un créneau proposé par le vendeur (Réponse AJAX).
     */
/**
 * Accepte un créneau proposé (peut être fait par l'acheteur OU le vendeur)
 */
// HandoverAppointmentController.php ou où tu as la méthode accept()
public function accept(HandoverAppointment $appointment)
{
    $order     = $appointment->shipping->order;
    $buyerId   = $order->user_id;
    $sellerId  = $order->article->user_id; // ou $order->seller_id selon ta structure

    if (!in_array(Auth::id(), [$buyerId, $sellerId])) {
        abort(403);
    }

    if ($appointment->status !== 'proposed') {
        return response()->json([
            'success' => false,
            'message' => 'Ce créneau n\'est plus disponible.'
        ], 400);
    }

    DB::beginTransaction();
    try {
        $appointment->update(['status' => 'accepted']);
        $appointment->shipping->update(['status' => 'scheduled']);
        $order->update(['status' => 'scheduled']);

        // Rejeter les autres propositions
        HandoverAppointment::where('shipping_id', $appointment->shipping_id)
            ->where('id', '!=', $appointment->id)
            ->update(['status' => 'rejected']);

        DB::commit();

        // Récupérer la conversation liée à la commande
        $conversation = $order->conversation; // Assure-toi que cette relation existe !
        // Si tu n’as pas de relation directe, tu peux faire :
        // $conversation = Conversation::where('order_id', $order->id)->first();

        $conversationUrl = $conversation
            ? route('messages.show', $conversation->id)
            : route('user.purchases'); // fallback

        return response()->json([
            'success'      => true,
            'message'      => 'Rendez-vous confirmé !',
            'redirect_url' => $conversationUrl
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("Erreur acceptation RDV #{$appointment->id}: " . $e->getMessage());

        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de la confirmation. Réessayez.'
        ], 500);
    }
}
    /**
     * L'acheteur refuse le créneau et propose une nouvelle date.
     */
    public function declineAndPropose(HandoverAppointment $appointment, Request $request)
    {
        // 1. Vérification de l'autorisation
        if (Auth::id() !== $appointment->shipping->order->user_id) {
            abort(403, 'Accès non autorisé.');
        }
        
        // 2. Validation
        $validated = $request->validate([
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'rejection_reason' => 'nullable|string|max:500', // Motif de refus
        ]);

        $newAppointmentDateTime = Carbon::createFromFormat('Y-m-d H:i', 
            $validated['appointment_date'] . ' ' . $validated['appointment_time']
        );

        DB::beginTransaction();
        try {
            // 3. Rejeter l'ancien créneau
            $appointment->update([
                'status' => 'rejected',
                'rejection_reason' => $validated['rejection_reason'],
            ]);
            
            $shipping = $appointment->shipping;
            
            
            // 4. Créer le nouveau créneau (proposé par l'acheteur)
            $newAppointment = HandoverAppointment::create([
                'shipping_id' => $shipping->id,
                'proposed_by' => 'buyer', // L'acheteur propose
                'appointment_at' => $newAppointmentDateTime,
                'status' => 'proposed',
            ]);
            
            // 5. Mettre à jour le statut du Shipping (revient à 'pending_scheduling')
           $shipping->update(['status' => 'scheduled_proposed']); 
            
            // 6. Notifier le vendeur (il doit maintenant répondre)
         //   $seller = User::find($shipping->order->seller_id);
        
            DB::commit();

            return redirect()->route('user.purchases')
                             ->with('success', "Votre contre-proposition ({$newAppointmentDateTime->format('d/m à H\hi')}) a été envoyée au vendeur.");

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur lors de la contre-proposition : " . $e->getMessage());
            return back()->withInput()->with('error', 'Une erreur est survenue lors de l\'envoi de votre proposition. Veuillez réessayer.');
        }
    }

public function confirmDelivery(Shipping $shipping, Request $request)
{
    $order    = $shipping->order;
    $userId   = Auth::id();
    $buyerId  = $order->user_id;
    $sellerId = $order->article->user_id;

    // Sécurité : seul l'acheteur ou le vendeur
    if (!in_array($userId, [$buyerId, $sellerId])) {
        abort(403);
    }

    // Doit y avoir un RDV accepté
    $appointment = $shipping->handoverAppointments()
        ->where('status', 'accepted')
        ->first();

    if (!$appointment) {
        $error = 'Aucun rendez-vous confirmé.';
        return $this->jsonOrRedirect([
            'success' => false,
            'message' => $error
        ], back()->with('error', $error));
    }

    // VÉRIFICATION DU CODE DE VALIDATION
    $inputCode = strtoupper(trim($request->input('validation_code', '')));
    $realCode  = strtoupper($shipping->validation_code ?? '');

    if ($inputCode !== $realCode || empty($realCode)) {
        $error = 'Code de validation incorrect ou manquant.';
        return $this->jsonOrRedirect([
            'success' => false,
            'message' => $error
        ], back()->with('error', $error));
    }

  DB::beginTransaction();
    try {
        // On définit la variable article tout de suite pour éviter l'erreur "unassigned variable"
        $article = $order->article;

        // 1. Mise à jour des statuts
        $shipping->update(['status' => 'delivered']);
        $order->update(['status' => 'delivered']);
        
        $article->update([
            'status' => \App\Enums\ArticleStatus::DELIVERED,
            'is_sold' => true
        ]);

        // 2. RÉCUPÉRATION DU MONTANT RÉEL (article_price de la table transaction)
        // On utilise l'ID de l'article qu'on vient de récupérer
        $transaction = Transaction::where('article_id', $article->id)
            ->where('status', 'paid')
            ->first();

        // On vérifie que la transaction existe ET que le vendeur a un portefeuille
        if ($transaction && $article->user && $article->user->wallet) {
            
            // article_price = le prix net vendeur (ex: 1800 centimes)
            $amountToRelease = (int) $transaction->article_price; 

            $article->user->wallet->deposit(
                $amountToRelease, 
                "Vente en main propre : Article #{$article->id} (Code validé)"
            );

            // On clôture financièrement la commande
            $order->update(['status' => 'completed']);
        } else {
            // Optionnel : Loguer si la transaction est introuvable pour comprendre pourquoi l'argent n'est pas versé
            Log::warning("Libération de fonds impossible pour l'article #{$article->id} : Transaction 'paid' introuvable.");
        }

        DB::commit();

        $successMsg = 'Remise validée avec succès ! Transaction terminée.';

        $conversation = $order->conversation ?? null;
        $redirectUrl = $conversation
            ? route('messages.show', $conversation->id)
            : ($userId === $buyerId ? route('user.purchases') : route('user.sold.items'));

        return $this->jsonOrRedirect([
            'success'      => true,
            'message'      => $successMsg,
            'redirect_url' => $redirectUrl
        ], back()->with('success', $successMsg));

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("Erreur confirmation livraison #{$shipping->id}: " . $e->getMessage());

        return $this->jsonOrRedirect([
            'success' => false,
            'message' => 'Erreur lors de la validation.'
        ], back()->with('error', 'Erreur lors de la validation.'));
    }
}

// Méthode magique qui gère AJAX + formulaire classique
private function jsonOrRedirect($jsonResponse, $redirectResponse)
{
    if (request()->wantsJson() || request()->ajax() || request()->header('X-Requested-With') === 'XMLHttpRequest') {
        return response()->json($jsonResponse);
    }

    return $redirectResponse;
}
public function validateByQr(Shipping $shipping, $code)
{
    if (!Auth::check()) {
      return redirect()->route('login');
    }
    $userId = Auth::id();
    $order = $shipping->order;
    $buyerId = $order->user_id;
    $sellerId = $order->article->user_id;
    // Sécurité : seul l'acheteur ou le vendeur peut valider via QR code
    if (!in_array($userId, [$buyerId, $sellerId])) {
        abort(403);
    }
    // Doit y avoir un RDV accepté
    $appointment = $shipping->handoverAppointments()
        ->where('status', 'accepted')
        ->first();
    if (!$appointment) {
        return redirect()->route('user.purchases')->with('error', 'Aucun rendez-vous confirmé.');   
    }
    // Vérification du code de validation
    if (strtoupper($code) !== strtoupper($shipping->validation_code)) {
        return redirect()->route('user.purchases')->with('error', 'Code de validation incorrect.');   
    }
    // Tout est bon → on valide la livraison
    DB::beginTransaction();
    try {
        $shipping->update(['status' => 'delivered']);
        $order->update(['status' => 'delivered']);
        $order->article->update([
            'status' => \App\Enums\ArticleStatus::DELIVERED,
            'is_sold' => true
        ]);
        DB::commit();
        return redirect()->route('user.purchases')->with('success', 'Remise validée avec succès ! Transaction terminée.');
    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("Erreur confirmation livraison via QR #{$shipping->id}: " . $e->getMessage());
        return redirect()->route('user.purchases')->with('error', 'Erreur lors de la validation.');
    }
} 
 public function tracking($orderId)
{
    $order = Order::with([
        'article.photos',
        'transaction',
        'shipping.handoverAppointments',
    ])->findOrFail($orderId);

    $currentUserId = (int) Auth::id();
    $buyerId = (int) $order->user_id;
    $sellerId = (int) $order->seller_id;

    if (!in_array($currentUserId, [$buyerId, $sellerId], true)) {
        abort(403, 'Vous n\'êtes pas autorisé à voir le suivi de cette commande.');
    }

    $shipping = $order->shipping;
    $appointments = $shipping?->handoverAppointments ?? collect();

    $acceptedAppointment = $appointments->firstWhere('status', 'accepted');
    $latestProposedAppointment = $appointments
        ->where('status', 'proposed')
        ->sortByDesc('appointment_at')
        ->first();

    $currentStep = $this->resolveCurrentStep($order, $shipping, $acceptedAppointment, $latestProposedAppointment);

    return view('orders.tracking', compact(
        'order',
        'shipping',
        'appointments',
        'acceptedAppointment',
        'latestProposedAppointment',
        'currentStep'
    ));
}

    private function resolveCurrentStep($order, $shipping, $acceptedAppointment, $latestProposedAppointment): int
    {
        if (in_array((string) $order->status?->value, ['delivered', 'completed'], true)) {
            return 5;
        }

        if ($acceptedAppointment) {
            return 4;
        }

        if ($latestProposedAppointment) {
            return 3;
        }

        if ($shipping && in_array((string) $shipping->status, ['scheduled_proposed', 'pending_scheduling', 'scheduled'], true)) {
            return 2;
        }

        return 1;
    }
}