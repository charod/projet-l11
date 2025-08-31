<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\DisputeMessage;
use App\Models\DisputeReport;
use App\Models\Message;
use App\Models\Order; // <-- Make sure to import the Order model
use App\Models\User; // <-- Make sure to import the User model
use App\Notifications\NewDisputeNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DisputeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
$disputes = Dispute::where('user_id',$user->id)
                     ->orWhere('seller_id',$user->id)
                     ->latest()->paginate(10);

        return view('disputes.index', compact('disputes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
 public function store(Request $request)
    {
        Log::info('Tentative de création d\'un litige.', ['user_id' => Auth::id(), 'order_id' => $request->order_id]);

        // 1. Validation des données
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'reasons' => 'required|string|max:255',
            'content' => 'required|string',
        ]);
        Log::info('Validation des données réussie.');

        // Récupérer la commande en dehors de la transaction
        $order = Order::findOrFail($request->order_id);
        Log::info('Commande récupérée.', ['order_id' => $order->id]);

        // Récupérer l'article et le vendeur avant la transaction pour éviter l'erreur de portée
        $article = $order->article;

        if (!$article) {
            Log::error('Échec de la création du litige : l\'article est introuvable pour la commande.', ['order_id' => $order->id]);
            return back()->with('error', 'L\'article lié à la commande est introuvable.');
        }

        $seller = $article->user;
        Log::info('Vendeur récupéré.', ['seller_id' => $seller->id]);

        // 2. Utilisation d'une transaction
        // On passe $order, $seller et $request à la closure via 'use'
        DB::transaction(function () use ($request, $order, $seller) {
            $user = Auth::user();
            Log::info('Début de la transaction pour la création du litige.');

            // 3. Création du litige
            $dispute = Dispute::create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'seller_id' => $seller->id,
                'reasons' => $request->reasons, 
                'status' => 'open',
            ]);
            Log::info('Litige créé avec succès.', ['dispute_id' => $dispute->id]);

            // 4. Création du premier message
            DisputeMessage::create([
                'user_id' => $user->id,
                'dispute_id' => $dispute->id,
                'content' => $request->content,
            ]);
            Log::info('Message de litige initial créé avec succès.');
        
            // 5. Envoi de la notification au vendeur
            $seller->notify(new NewDisputeNotification($dispute));
            Log::info('Notification de nouveau litige envoyée au vendeur.', ['seller_id' => $seller->id, 'dispute_id' => $dispute->id]);
        });

        Log::info('Transaction de litige terminée avec succès. Redirection en cours.');

        // 6. Redirection avec un message de succès
        return back()->with('success', 'Votre litige a été créé avec succès. Le vendeur a été notifié.');
    }
    /**
     * Display the specified resource.
     */
    public function show(Dispute $dispute)
    {
        // Vérifier que l'utilisateur actuel est impliqué dans le litige
        if ($dispute->user_id !== Auth::id() && $dispute->order->seller_id !== Auth::id()) {
            abort(403);
        }

        // Charger les messages et les utilisateurs associés
        $dispute->load('messages.user');

        return view('disputes.show', compact('dispute'));
    }

    

    /**
     * Show the form for editing the specified resource.
     */
    public function reply(Request $request, Dispute $dispute)
{
    $request->validate(['content' => 'required|string']);

    // Vérifier que l'utilisateur est autorisé à répondre
    if ($dispute->user_id !== Auth::id() && $dispute->order->seller_id !== Auth::id()) {
        abort(403);
    }
    
    // Créer le nouveau message
    DisputeMessage::create([
        'dispute_id' => $dispute->id,
        'user_id' => Auth::id(),
        'content' => $request->content
    ]);
// Notifier un nouveau message (optionnel)

    return back()->with('success', 'Votre réponse a été envoyée.');
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function sellerIndex()
    {
        $disputes = Auth::user()->disputesAsSeller()->latest()->get();

        return view('disputes.seller_index', compact('disputes'));
    }
    public function disputesReport(Dispute $dispute, request $request)
    {
        // Vérifier que l'utilisateur actuel est impliqué dans le litige
        if ($dispute->user_id !== Auth::id() && $dispute->order->seller_id !== Auth::id()) {
            abort(403);
        }

        // Logique pour signaler le litige (par exemple, envoyer une notification à un administrateur)
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'dispute_id' => 'required|exists:disputes,id',
            'reason' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);
$existingReport = DisputeReport::where('dispute_id', $dispute->id)
                                ->where('user_id', Auth::id())
                                ->first();
        if ($existingReport) {
            return back()->with('error', 'Vous avez déjà signalé ce litige.');
        } 
        try{
            $report = new DisputeReport();
            $report->user_id = Auth::id();
            $report->dispute_id = $dispute->id;
            $report->reason = $request->reason;
            $report->description = $request->description;   
            $report->save();
        

        return back()->with('success', 'Le litige a été signalé aux administrateurs pour examen.');
    }
        catch(\Exception $e){
            Log::error('Erreur lors du signalement du litige.', ['error' => $e->getMessage()]);
            return back()->with('error', 'Une erreur est survenue lors du signalement du litige. Veuillez réessayer plus tard.');
        }
}
}
