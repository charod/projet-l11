<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Dispute;
use App\Models\DisputeAttachment;
use App\Models\DisputeMessage;
use App\Models\DisputeReport;
use App\Models\Message;
use App\Models\Order; // <-- Make sure to import the Order model
use App\Models\User; // <-- Make sure to import the User model
use App\Notifications\NewDisputeMessageNotification;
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
    // 1. Validation avec messages personnalisés pour éviter le "validation.min.string"
    $messages = [
        'content.min' => 'Veuillez fournir une description plus détaillée (au moins 10 caractères).',
        'reasons.required' => 'Le motif est obligatoire.',
    ];

    $validated = $request->validate([
        'order_id'   => 'required|exists:orders,id',
        'reasons'    => 'required|string|max:255',
        'content'    => 'required|string|min:10',
        'attachments.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:10240',
    ], $messages);

    $order = Order::findOrFail($request->order_id);

    // 2. Sécurités
    if ($order->user_id !== Auth::id()) {
        return back()->with('error', 'Action non autorisée.');
    }

    $seller = $order->article->user;

    if ($order->dispute) {
        return back()->with('error', 'Un litige est déjà ouvert.');
    }

    try {
        $dispute = DB::transaction(function () use ($request, $order, $seller) {
            // Création du litige
            $dispute = Dispute::create([
                'order_id'  => $order->id,
                'user_id'   => Auth::id(),
                'seller_id' => $seller->id,
                'reasons'   => $request->reasons,
                'status'    => 'open',
            ]);

            // Création du message
            $message = DisputeMessage::create([
                'dispute_id' => $dispute->id,
                'user_id'    => Auth::id(),
                'content'    => $request->content,
            ]);

            // Pièces jointes
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    DisputeAttachment::create([
                        'dispute_message_id' => $message->id,
                        'filename'           => $file->getClientOriginalName(),
                        'path'               => $file->store('disputes/' . $dispute->id, 'public'),
                        'mime_type'          => $file->getMimeType(),
                        'size'               => $file->getSize(),
                    ]);
                }
            }

            $seller->notify(new NewDisputeNotification($dispute));
            
            return $dispute;
        });

        return redirect()->route('disputes.show', $dispute->id)
                         ->with('success', 'Litige créé avec succès.');

    } catch (\Exception $e) {
        Log::error('Erreur litige: ' . $e->getMessage());
        return back()->withInput()->with('error', 'Erreur lors de la sauvegarde. Veuillez réessayer.');
    }
}
    /**
     * Display the specified resource.
     */
    public function show(Dispute $dispute)
    {
        // Vérifier que l'utilisateur actuel est impliqué dans le litige
    if ($dispute->user_id !== Auth::id() && $dispute->seller_id !== Auth::id()) {
        abort(403);
    }

        // Charger les messages et les utilisateurs associés
      $dispute->load(['messages.attachments', 'messages.user']);

        return view('disputes.show', compact('dispute'));
    }

    

    /**
     * Show the form for editing the specified resource.
     */
public function reply(Request $request, Dispute $dispute)
{
    // 1. Validation
    $request->validate([
        'content' => 'required|string|min:2',
        'attachments.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,pdf|max:10240',
    ]);

    // 2. Vérification de sécurité
    $isUser = $dispute->user_id === Auth::id();
    $isSeller = $dispute->seller_id === Auth::id();

    if (!$isUser && !$isSeller) {
        abort(403, 'Vous n\'êtes pas autorisé à répondre à ce litige.');
    }

    try {
        // AJOUT DE $isUser DANS LE "use" ICI :
        DB::transaction(function () use ($request, $dispute, $isUser) {
            
            // 3. Créer le message
            $message = DisputeMessage::create([
                'dispute_id' => $dispute->id,
                'user_id'    => Auth::id(),
                'content'    => $request->content
            ]);

            // 4. Gérer les fichiers
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('disputes/' . $dispute->id, 'public');

                    DisputeAttachment::create([
                        'dispute_message_id' => $message->id,
                        'filename'           => $file->getClientOriginalName(),
                        'path'               => $path,
                        'mime_type'          => $file->getMimeType(),
                        'size'               => $file->getSize(),
                    ]);
                }
            }
            
            // 5. Mettre à jour la date
            $dispute->touch();

            // 6. Notifier l'autre partie
            // Maintenant $isUser est bien accessible car il est dans le "use"
            $recipient = $isUser ? $dispute->seller : $dispute->user;
            
            if ($recipient) {
                $recipient->notify(new NewDisputeMessageNotification($dispute, $message));
            }
            Log::info('Réponse au litige enregistrée avec succès.', ['dispute_id' => $dispute->id, 'message_id' => $message->id]);
        });

        return back()->with('success', 'Votre réponse a été envoyée avec succès.');

    } catch (\Exception $e) {
        Log::error('Erreur lors de la réponse au litige : ' . $e->getMessage());
        return back()->with('error', 'Une erreur est survenue lors de l\'envoi de votre message.');
    }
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
