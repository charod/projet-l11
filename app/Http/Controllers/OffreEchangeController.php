<?php

namespace App\Http\Controllers;

use App\Enums\EchangeStatus;
use App\Enums\OffreEchangeStatus;
use App\Enums\ReservationStatus;
use App\Http\Controllers\Controller; // Assurez-vous que c'est bien le Controller de Laravel
use App\Models\Conversation;
use App\Models\Echange;
use App\Models\Message;
use App\Models\OffreEchange;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class OffreEchangeController extends Controller
{
      protected $messageController; // Étape 1 : Déclarez la propriété

    public function __construct(MessageController $messageController)
    {
        $this->messageController = $messageController; // Étape 2 : Initialisez la propriété via le constructeur
    }

    public function store(Request $request)
    {
        $proposeur = Auth::user();
        $rules = [
            'echange_cible_id' => ['required', 'exists:echanges,id'],
            'receveur_id' => ['required', 'exists:users,id'],
            'propose_type' => ['required', Rule::in(['my_listed_item', 'new_item'])],
            'message' => ['nullable', 'string', 'max:1000'],
        ];

        if ($request->input('propose_type') === 'my_listed_item') {
            $rules['echange_propose_id'] = [
                'required',
                'exists:echanges,id',
                // Règle: l'article proposé doit appartenir à l'utilisateur connecté
                Rule::exists('echanges', 'id')->where(function ($query) use ($proposeur) {
                    $query->where('user_id', $proposeur->id);
                }),
                // Règle: l'article proposé ne doit pas être le même que l'article ciblé
                Rule::notIn([$request->input('echange_cible_id')])
            ];
        } else { // 'new_item'
            $rules['description_propose_hors_bdd'] = ['required', 'string', 'max:255'];
            $rules['photos_propose_hors_bdd'] = ['nullable', 'array', 'max:3'];
            $rules['photos_propose_hors_bdd.*'] = ['image', 'mimes:jpeg,png,jpg,gif', 'max:5120'];
        }

        try {
            $validatedData = $request->validate($rules);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        // Vérification de la non-auto-proposition
        if ($proposeur->id == $validatedData['receveur_id']) {
            return redirect()->back()->withErrors(['receveur_id' => 'Vous ne pouvez pas vous proposer un échange à vous-même.'])->withInput();
        }

        // Vérification de la propriété de l'article ciblé
        $echangeCible = Echange::findOrFail($validatedData['echange_cible_id']);
        if ($echangeCible->user_id != $validatedData['receveur_id']) {
            return redirect()->back()->withErrors(['echange_cible_id' => 'L\'échange cible ne correspond pas au receveur spécifié.'])->withInput();
        }

        DB::beginTransaction();
        try {
            $echangeProposeId = null;
            $descriptionProposeHorsBdd = null;
            $photosProposeHorsBdd = [];
            if ($validatedData['propose_type'] === 'my_listed_item') {
                $echangeProposeId = $validatedData['echange_propose_id'];
            } else { // 'new_item'
                $descriptionProposeHorsBdd = $validatedData['description_propose_hors_bdd'];

                if ($request->hasFile('photos_propose_hors_bdd')) {
                    foreach ($request->file('photos_propose_hors_bdd') as $photo) {
                        $path = $photo->store('photos_echanges', 'public');
                        // Stocker le chemin relatif au dossier de stockage, pas l'URL complète ici
                        // L'URL sera générée via Storage::url() lors de l'affichage
                        $photosProposeHorsBdd[] = $path; 
                    }
                }
            }
  $receveur = User::findOrFail($validatedData['receveur_id']);
       $conversation = Conversation::findOrCreateExchangeConversation($proposeur, $receveur, $echangeCible);

if (!$conversation) {
    throw new \Exception('Impossible de trouver ou créer la conversation.');
}

           $offreEchange = OffreEchange::create([
    'proposeur_id' => $proposeur->id,
    'receveur_id' => $validatedData['receveur_id'],
    'echange_propose_id' => $echangeProposeId,
    'description_propose_hors_bdd' => $descriptionProposeHorsBdd,
    'photos_propose_hors_bdd' => $photosProposeHorsBdd,
    'echange_cible_id' => $echangeCible->id,
    'message' => $validatedData['message'] ?? null,
    'status' => OffreEchangeStatus::PENDING,
    'conversation_id' => $conversation->id,
]);

$userMessage = trim((string) ($validatedData['message'] ?? ''));

$propositionLabel = $validatedData['propose_type'] === 'my_listed_item'
    ? 'Article proposé : ' . optional(Echange::find($echangeProposeId))->name
    : 'Article proposé : ' . $descriptionProposeHorsBdd;

$messageContent = "🔁 Proposition d’échange\n\n";
$messageContent .= "Article demandé : {$echangeCible->name}\n";
$messageContent .= "{$propositionLabel}\n\n";
$messageContent .= "💬 Message reçu : ";
$messageContent .= $userMessage !== '' ? $userMessage : 'Aucun message ajouté.';

Message::create([
    'conversation_id' => $conversation->id,
    'sender_id'       => $proposeur->id,
    'recipient_id'    => $receveur->id,
    'echange_id'      => $echangeCible->id,
    'content'         => $messageContent,
    'read'            => false,
]);

DB::commit();

            return redirect()->route('messages.show_exchange_conversation', $conversation->id) // Assurez-vous que c'est la bonne route 'messages.conversation'
                             ->with('success', 'Votre proposition d\'échange a été envoyée avec succès !');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors de la création de l\'offre d\'échange: ' . $e->getMessage(), ['exception' => $e, 'request' => $request->all()]);
            return redirect()->back()->withErrors(['error' => 'Une erreur est survenue lors de la création de l\'offre d\'échange. Veuillez réessayer.'])->withInput();
        }
    }
    public function index()
    {
        $user = Auth::user();

        // Offres reçues
        $offresRecues = OffreEchange::where('receveur_id', $user->id)
            ->with(['proposeur', 'echangePropose', 'echangeCible'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Offres envoyées
        $offresEnvoyees = OffreEchange::where('proposeur_id', $user->id)
            ->with(['receveur', 'echangePropose', 'echangeCible'])
            ->orderBy('created_at', 'desc')
            ->get();
         $offresRecuesEnattente = OffreEchange::where('receveur_id', $user->id)
            ->where('status', OffreEchangeStatus::PENDING) // Utiliser l'énumération correctement
            ->with(['proposeur', 'echangePropose'])
            ->get();
           $offresEnvoyeesEnattente = OffreEchange::where('proposeur_id', $user->id)
            ->where('status', OffreEchangeStatus::PENDING) // Utiliser l'énumération correctement
            ->with(['receveur', 'echangePropose'])
            ->get();    

        return view('offres_echange.index', compact('offresRecues', 'offresEnvoyees','offresRecuesEnattente','offresEnvoyeesEnattente'));
    }
    public function show(OffreEchange $offreEchange)
    {
        // Vérifier l'autorisation : seul le proposeur ou le receveur peut voir l'offre.
        if (Auth::id() !== $offreEchange->proposeur_id && Auth::id() !== $offreEchange->receveur_id) {
            abort(403, 'Vous n\'êtes pas autorisé à voir cette offre.');
        }

        // Charger les relations nécessaires pour l'affichage complet de l'offre
        $offreEchange->load(['proposeur', 'echangePropose', 'echangeCible']);

        return view('offres.show', compact('offreEchange'));
    }
    public function accept(OffreEchange $offreEchange)
    {
        // Vérifier que l'utilisateur connecté est le receveur de l'offre
        if (Auth::id() !== $offreEchange->receveur_id) {
            abort(403, 'Vous n\'êtes pas autorisé à accepter cette offre.');
        }

        // verifier que l'offre est en attente
        if ($offreEchange->status !== OffreEchangeStatus::PENDING) {
            return redirect()->back()->withErrors(['error' => 'Cette offre ne peut pas être acceptée.']);
        }

        DB::beginTransaction(); // Début de la transaction

        try {
            $offreEchange->status = OffreEchangeStatus::ACCEPTED;
            $offreEchange->save();

            $articleCible = $offreEchange->echangeCible; // L'article du receveur
            $articlePropose = $offreEchange->echangePropose; // L'article du proposeur (peut être null si hors BDD)
  $expiresAt = now()->addHours(336);
            // Logique de transfert de propriété et de réservation
            // Logique de transfert de propriété et de réservation
            if ($articleCible) {
                // Définir la date d'expiration (par exemple, 48 heures après la réservation)
              

                Reservation::create([
                    'echange_id'       => $articleCible->id,
                    'user_id'          => $offreEchange->proposeur_id,
                    'offre_echange_id' => $offreEchange->id,
                    'reserved_at'      => now(),
                    'expires_at'       => $expiresAt, // <-- AJOUTÉ
                    'notes'            => 'Réservé suite à l\'acceptation de l\'offre d\'échange #' . $offreEchange->id,
                    'status'           => ReservationStatus::ACTIVE // S'assurer que le statut est actif
            
                ]);

                $articleCible->status = EchangeStatus::RESERVED;
                $articleCible->save();
            }
   if ($articlePropose) {
                // Définir la date d'expiration (la même pour les deux articles de l'offre)
                // Assurez-vous que les deux réservations ont la même date d'expiration si elles sont liées à la même offre
            // Utiliser la même expiration que pour articleCible

                Reservation::create([
                    'echange_id'       => $articlePropose->id,
                    'user_id'          => $offreEchange->receveur_id,
                    'offre_echange_id' => $offreEchange->id,
                    'reserved_at'      => now(),
                    'expires_at'       => $expiresAt, // <-- AJOUTÉ
                    'notes'            => 'Réservé suite à l\'acceptation de l\'offre d\'échange #' . $offreEchange->id,
                    'status'           => ReservationStatus::COMPLETED // S'assurer que le statut est actif
                ]);

                $articlePropose->status = EchangeStatus::SOLD;
                $articlePropose->save();
            }

            
            $idsToRejectOffersFor = [];
            if ($articleCible) {
                $idsToRejectOffersFor[] = $articleCible->id;
            }
            if ($articlePropose) { // Seulement si l'article proposé est un article de la BDD
                $idsToRejectOffersFor[] = $articlePropose->id;
            }

            if (!empty($idsToRejectOffersFor)) {
                OffreEchange::where(function ($query) use ($idsToRejectOffersFor) {
                    $query->whereIn('echange_cible_id', $idsToRejectOffersFor)
                          ->orWhereIn('echange_propose_id', $idsToRejectOffersFor);
                })
                ->where('id', '!=', $offreEchange->id) // Ne pas annuler l'offre qu'on vient d'accepter
                ->where('status', OffreEchangeStatus::PENDING->value)
                ->update(['status' => OffreEchangeStatus::REJECTED->value]);
            }


            // Envoyer un message dans la conversation pour notifier l'acceptation
            Message::create([
                'conversation_id' => $offreEchange->conversation_id,
                'sender_id' => $offreEchange->receveur_id,
                'recipient_id' => $offreEchange->proposeur_id,
                'content' => 'L\'offre d\'échange pour votre article "' . ($articlePropose->name ?? 'non listé') . '" contre "' . $articleCible->name . '" a été acceptée ! Les articles sont maintenant réservés. Veuillez finaliser l\'échange.',
                'read' => false,
            ]);
            Log::info('Transaction réussie et msg envoyé pour l\'acceptation de l\'offre d\'échange ID: ' . $offreEchange->id);
            
            DB::commit(); // Fin de la transaction

            return back()->with('success', 'Offre d\'échange acceptée avec succès ! Les articles sont maintenant réservés.');

        } catch (\Exception $e) {
            DB::rollBack(); // Annulation en cas d'erreur
            Log::error('Erreur lors de l\'acceptation de l\'offre: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Une erreur est survenue lors de l\'acceptation de l\'offre.');
        }
    }
     public function reject(OffreEchange $offreEchange)
    {
        // 1. Vérifier l'autorisation : Seul le receveur de l'offre peut la refuser
        if (Auth::id() !== $offreEchange->receveur_id) {
            return back()->with('error', 'Vous n\'êtes pas autorisé à refuser cette offre.');
        }

        // 2. Vérifier que l'offre est toujours en attente
        if ($offreEchange->status->value !== OffreEchangeStatus::PENDING->value) {
            return back()->with('error', 'Cette offre n\'est plus en attente et ne peut être refusée.');
        }

        try {
            DB::beginTransaction();

            // Mettre à jour le statut de l'offre à 'REJECTED'
            $offreEchange->status = OffreEchangeStatus::REJECTED;
            $offreEchange->save();

            // Envoyer un message dans la conversation pour notifier le refus
            // Chargez les relations pour obtenir les noms
            $offreEchange->load(['echangePropose', 'echangeCible']);
            $articleProposeName = $offreEchange->echangePropose->name ?? 'votre article proposé';
            $articleCibleName = $offreEchange->echangeCible->name ?? 'l\'article cible';

            Message::create([
                'conversation_id' => $offreEchange->conversation_id, // Assurez-vous que OffreEchange a bien un conversation_id
                'sender_id' => $offreEchange->receveur_id,
                'recipient_id' => $offreEchange->proposeur_id,
                'content' => 'L\'offre d\'échange pour ' . $articleProposeName . ' contre ' . $articleCibleName . ' a été refusée.',
                'read' => false,
            ]);

            DB::commit();

            return back()->with('success', 'Offre d\'échange refusée avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur lors du refus de l\'offre: ' . $e->getMessage(), ['exception' => $e]);
            return back()->with('error', 'Une erreur est survenue lors du refus de l\'offre.');
        }
    }
            public function finalizeOffreEchange(OffreEchange $offreEchange)
    {
        $reservations = Reservation::where('offre_echange_id', $offreEchange->id)->get();

        $allReservationsCompleted = $reservations->every(function ($reservation) {
            return $reservation->status === ReservationStatus::COMPLETED->value;
        });

        if ($allReservationsCompleted) {
            DB::beginTransaction();
            try {
                // Optionnel : marquer l'offre elle-même comme COMPLETED
                $offreEchange->status = OffreEchangeStatus::COMPLETED; // <-- Utiliser votre enum OffreEchangeStatus
                $offreEchange->save();

                // Marquer les échanges comme EXCHANGED et définir completed_at
                foreach ($reservations as $reservation) {
                    $echange = $reservation->echange;
                    if ($echange) {
                        $echange->status = EchangeStatus::EXCHANGED; // <-- STATUT IMPORTANT : EXCHANGED
                        $echange->completed_at = now(); // <-- DÉFINITION DE LA DATE DE COMPLÉTION
                        $echange->save();
                    }
                }

                // Envoyer les messages de finalisation aux deux parties
                // L'auteur du message peut être le proposeur ou le receveur, ou un user système (Auth::id())
                $proposeur = $offreEchange->proposeur;
                $receveur = $offreEchange->receveur;

                if ($proposeur && $receveur) {
                    $conversation = Conversation::between($proposeur->id, $receveur->id)->first(); // Assurez-vous d'avoir une conversation adéquate
                    
                    if ($conversation) {
                         Message::create([
                            'conversation_id' => $conversation->id,
                            'sender_id' => Auth::id(), // Ou $proposeur->id ou $receveur->id, selon qui déclenche la finalisation
                            'recipient_id' => $receveur->id,
                            'echange_id' => $offreEchange->echangeCible->id ?? null, // L'échange cible
                            'content' => 'L\'échange pour "' . ($offreEchange->echangePropose->name ?? 'votre article') . '" contre "' . ($offreEchange->echangeCible->name ?? 'l\'article ciblé') . '" a été FINALISÉ avec succès ! Vous pouvez maintenant laisser un avis.',
                            'read' => false,
                        ]);
                        Message::create([
                            'conversation_id' => $conversation->id,
                            'sender_id' => Auth::id(),
                            'recipient_id' => $proposeur->id,
                            'echange_id' => $offreEchange->echangePropose->id ?? null, // L'échange proposé
                            'content' => 'L\'échange pour "' . ($offreEchange->echangeCible->name ?? 'l\'article ciblé') . '" contre "' . ($offreEchange->echangePropose->name ?? 'votre article') . '" a été FINALISÉ avec succès ! Vous pouvez maintenant laisser un avis.',
                            'read' => false,
                        ]);
                    }
                }


                DB::commit();
                Log::info('OffreEchange ID: ' . $offreEchange->id . ' et ses articles associés marqués comme EXCHANGED.');
                return true;
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Erreur lors de la finalisation de l\'offre d\'échange ' . $offreEchange->id . ': ' . $e->getMessage(), ['exception' => $e]);
                return false;
            }
        }
        return false;
    }
}