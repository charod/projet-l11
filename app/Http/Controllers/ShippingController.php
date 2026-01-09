<?php

namespace App\Http\Controllers;

use App\Models\HandoverAppointment;
use App\Models\Shipping;
use App\Models\User;
use App\Notifications\HandoverDateProposed;
use Doctrine\DBAL\Driver\PDO\Exception;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Importez la facade Pdf si vous l'utilisez
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str; // Importez Str

class ShippingController extends Controller
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    // Méthode pour afficher ou télécharger l'étiquette (adaptée pour l'affichage dans le navigateur)
    public function showLabel(Shipping $shipping)
    {
        // Charger les relations nécessaires pour les vérifications d'autorisation
        $shipping->load('order.user', 'order.seller');

        $user = Auth::user();
        $isBuyer = $shipping->order->user_id === $user->id;
        $isSeller = $shipping->order->seller_id === $user->id;

        if (!$isBuyer && !$isSeller) {
            abort(403, 'Vous n\'avez pas accès à cette étiquette.');
        }

        // Vérifier si l'URL de l'étiquette est un chemin de stockage local
        if (Str::startsWith($shipping->label_url, 'labels/')) {
            $filePath = $shipping->label_url; // C'est déjà un chemin relatif à storage/app
            
            if (Storage::exists($filePath)) {
                // Retourner le fichier pour l'affichage dans le navigateur
                // L'en-tête Content-Type sera déduit automatiquement
                return Storage::response($filePath); 
            } else {
                // Le fichier local n'existe pas, cela pourrait être une erreur ou le fichier a été supprimé.
                Log::warning("Fichier d'étiquette local introuvable pour Shipping ID: {$shipping->id}, path: {$filePath}");
            }
        } 
        // Si label_url est une URL externe valide (fournie directement par l'API et non téléchargée)
        // ou si le fichier local n'a pas été trouvé.
        if (filter_var($shipping->label_url, FILTER_VALIDATE_URL)) {
             return redirect()->away($shipping->label_url);
        }

        // Fallback si l'étiquette n'est ni locale ni une URL externe valide
        abort(404, 'L\'étiquette de livraison n\'a pas pu être trouvée.');
    }

    // Cette méthode est spécifiquement pour le TÉLÉCHARGEMENT de l'étiquette (normalement utilisée par le vendeur)
    // Elle remplace avantageusement la route anonyme que nous avions créée précédemment.
    public function downloadLabel(Shipping $shipping)
    {
        // Charger les relations nécessaires pour les vérifications d'autorisation
        $shipping->load('order.user', 'order.seller');

        $user = Auth::user();
        // Seul le vendeur devrait pouvoir télécharger son étiquette
        if ($shipping->order->seller_id !== $user->id) {
            abort(403, 'Vous n\'êtes pas autorisé à télécharger cette étiquette.');
        }

        // Si l'étiquette a été stockée localement (ex: Mondial Relay)
        if (Str::startsWith($shipping->label_url, 'labels/')) {
            $filePath = $shipping->label_url;
            if (Storage::exists($filePath)) {
                // Télécharger le fichier PDF avec un nom lisible
                return Storage::download($filePath, 'mondialrelay-label-' . $shipping->tracking_number . '.pdf');
            } else {
                Log::warning("Fichier d'étiquette local introuvable pour le téléchargement. Shipping ID: {$shipping->id}, path: {$filePath}");
            }
        } 
        // Si label_url est une URL externe (fournie directement par l'API et non téléchargée)
        // ou si le fichier local n'a pas été trouvé, rediriger.
        if (filter_var($shipping->label_url, FILTER_VALIDATE_URL)) {
            // Dans ce cas, nous ne pouvons pas forcer le téléchargement, juste rediriger
            return redirect()->away($shipping->label_url);
        }

        abort(404, 'L\'étiquette de livraison n\'a pas pu être trouvée ou téléchargée.');
    }


   public function generateOrderSummaryPdf(Shipping $shipping)
    {
        // Charger les relations nécessaires
        $shipping->load([
            'order.seller:id,name,address1,postal_code,city_name,country_code',
            'order.buyer:id,name',
            'order.article:id,name'
        ]);

        if (!$shipping->order) {
            abort(404, 'Commande introuvable.');
        }

        // Vous pouvez ajouter ici des vérifications d'autorisation si nécessaire
        // (ex: seul l'acheteur ou le vendeur peut générer le récapitulatif).
        $user = Auth::user();
        if ($shipping->order->user_id !== $user->id && $shipping->order->seller_id !== $user->id) {
            abort(403, 'Vous n\'êtes pas autorisé à générer ce récapitulatif.');
        }

        // Utilisez la vue 'shippings.pdf_label' si elle est conçue pour un récapitulatif,
        // ou créez une nouvelle vue 'shippings.order_summary_pdf'.
        return Pdf::loadView('shippings.pdf_label', [ // Ou shippings.order_summary_pdf
            'shipping' => $shipping
        ])->download('recapitulatif-commande-'.$shipping->order->id.'.pdf');
    }

    public function tracking(Shipping $shipping)
    {
        $shipping->load(['order.article', 'order.article.photos','order.buyer', 'order.seller']);

        $user = Auth::user();
        $isBuyer = $shipping->order->user_id === $user->id;
        $isSeller = $shipping->order->seller_id === $user->id;
        
        if (!$isBuyer && !$isSeller) {
            abort(403, 'Vous n\'avez pas accès à ce suivi.');
        }

        $trackingUrls = [
            'colissimo' => "https://www.laposte.fr/outils/suivre-vos-envois?code={$shipping->tracking_number}",
            'mondialrelay' => "https://www.mondialrelay.fr/suivi-de-colis/?NumeroExpedition={$shipping->tracking_number}",
            'chronopost' => "https://www.chronopost.fr/fr/expedier/outils/suivre-vos-envois?listeNumerosLT={$shipping->tracking_number}",
            'dhl' => "https://www.dhl.com/fr-fr/home/tracking/tracking-parcel.html?submit=1&tracking-id={$shipping->tracking_number}"
        ];

        $provider = strtolower($shipping->provider);
        
        if (array_key_exists($provider, $trackingUrls)) {
            return redirect()->away($trackingUrls[$provider]);
        }

        // Fallback si le transporteur n'est pas dans la liste des URLs externes.
        // Vous pouvez afficher ici une vue avec le numéro de suivi et un message.
        return view('shippings.tracking', [
            'shipping' => $shipping,
            'isBuyer' => $isBuyer,
            'isSeller' => $isSeller,
            'article' => $shipping->order->article,
            'manual_tracking_link' => "https://www.google.com/search?q=suivi+colis+{$shipping->tracking_number}" // Une recherche Google par défaut
        ]);
    }
public function showScheduleForm(Shipping $shipping)
{
    
    $article = $shipping->order->article; 
    $this->authorize('update', $article); // Vérifie que c'est bien le vendeur

    // Passer les données de la transaction/adresse si nécessaire.
    return view('shippings.schedule_handover', compact('shipping', 'article'));
}

public function storeSchedule(Shipping $shipping, Request $request)
{
    // 1. Valider et combiner date et heure
    $validated = $request->validate([
        'appointment_date' => 'required|date|after_or_equal:today',
        'appointment_time' => 'required|date_format:H:i',
    ]);

    // Créer un objet DateTime pour le stockage
    $appointmentDateTime = \Carbon\Carbon::createFromFormat('Y-m-d H:i', 
        $validated['appointment_date'] . ' ' . $validated['appointment_time']
    );

    // 2. Enregistrer le créneau dans la nouvelle table
    $appointment = HandoverAppointment::create([
        'shipping_id' => $shipping->id,
        'proposed_by' => 'seller', // Le vendeur propose
        'appointment_at' => $appointmentDateTime,
        'status' => 'proposed',
    ]);
    
    // 3. Mettre à jour le statut du Shipping
    $shipping->update(['status' => 'scheduled_proposed']); // Statut : créneau proposé
    
    // 4. Notifier l'acheteur
   // $buyer = User::find($shipping->order->user_id);
   // $buyer->notify(new HandoverDateProposed($shipping, $appointment)); // Passer le créneau à la notif
    
    return redirect()->route('user.sold.items')
                     ->with('success', "Date de remise proposée. L'acheteur a été notifié.");
}


}