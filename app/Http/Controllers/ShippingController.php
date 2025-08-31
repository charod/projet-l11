<?php

namespace App\Http\Controllers;

use App\Models\Shipping;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ShippingController extends Controller
{
   public function showLabel(Shipping $shipping)
{
    $user = Auth::user();
    $isBuyer = $shipping->order->user_id === $user->id;
    $isSeller = $shipping->order->seller_id === $user->id;

    if (!$isBuyer && !$isSeller) {
        abort(403);
    }

  $filePath = storage_path('app/public/' . $shipping->label_url);


    if (!file_exists($filePath)) {
        abort(404, 'Étiquette non disponible');
    }

    return response()->file($filePath);
}

public function generatePdf(Shipping $shipping)
{
    $shipping->load([
        'order.seller:id,name,address,postal_code,city',
        'order.buyer:id,name',
        'order.article:id,name'
    ]);

    // Vérification supplémentaire
    if (!$shipping->order) {
        abort(404, 'Commande introuvable');
    }

    return Pdf::loadView('shippings.pdf_label', [
        'shipping' => $shipping
    ])->download('bon-de-livraison-'.$shipping->id.'.pdf');
}
public function tracking(Shipping $shipping)
{
    
    // Chargez les relations nécessaires
    $shipping->load(['order.article', 'order.article.photos','order.buyer', 'order.seller']);

    // Vérification de l'accès
    $user = Auth::user();
    $isBuyer = $shipping->order->user_id === $user->id;
    $isSeller = $shipping->order->seller_id === $user->id;
    
    if (!$isBuyer && !$isSeller) {
        abort(403, 'Vous n\'avez pas accès à ce suivi');
    }

    // Déterminez l'URL de suivi en fonction du transporteur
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

    return view('shippings.tracking', [
        'shipping' => $shipping,
        'isBuyer' => $isBuyer,
        'isSeller' => $isSeller,
        'article' => $shipping->order->article
    ]);
}
}
