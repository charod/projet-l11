<?php

namespace App\Http\Controllers;

use App\Enums\ArticleStatus;
use App\Events\NewMessage;
use App\Events\UserTyping; // Assurez-vous d'importer l'événement UserTyping
use App\Models\Article;
use App\Models\Conversation;
use App\Models\Echange; // Importer le modèle Echange
use App\Models\Message;
use App\Models\OffreEchange; // Importer le modèle OffreEchange
use App\Models\ReservationRequest; // Importer le modèle ReservationRequest
use App\Models\Avis; // Importer le modèle Avis
use App\Models\User;
use App\Notifications\MessageReceived;
use App\Services\PerspectiveService;
use App\Services\ScamDetector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage; // Importer la façade Storage
use App\Enums\EchangeStatus; // Assurez-vous d'importer votre Enum pour les statuts d'échange
use App\Enums\OffreEchangeStatus; // Assurez-vous d'importer votre Enum pour les statuts d'offre d'échange
use App\Enums\ReservationRequestStatus; // Assurez-vous d'importer votre Enum pour les statuts de demande de réservation
use App\Models\Donation;

class MessageController extends Controller
{
    protected $perspective;
    protected $scamDetector;

    public function __construct(PerspectiveService $perspective, ScamDetector $scamDetector)
    {
        $this->perspective = $perspective;
        $this->scamDetector = $scamDetector;
    }

    public function conversationList()
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Non authentifié');
        }

        $conversations = Conversation::where(function ($query) use ($user) {
            $query->where('user_one_id', $user->id)
                ->orWhere('user_two_id', $user->id);
        })
            ->with(['article.photos', 'userOne', 'userTwo',
                'messages' => function ($query) {
                    $query->latest()->limit(1);
                }])
            ->get();

        $processedConversations = $conversations->map(function ($conversation) use ($user) {
            $interlocutor = ($conversation->user_one_id == $user->id)
                ? $conversation->userTwo
                : $conversation->userOne;

            $latestMessage = $conversation->messages->first();

            return (object) [
                'id' => $conversation->id,
                'article' => $conversation->article,
                'latest_message' => $latestMessage,
                'interlocutor' => $interlocutor,
                'unread_count' => $conversation->messages()
                    ->where('recipient_id', $user->id)
                    ->where('read', false)
                    ->count(),
            ];
        })->filter(function ($conv) {
            return $conv->article !== null;
        })->sortByDesc(function ($conv) {
            return $conv->latest_message ? $conv->latest_message->created_at : now();
        });

        return view('messages.conversation', ['processedConversations' => $processedConversations, 'type' => 'article']);
    }

    public function create()
    {
        return view('messages.create');
    }

 public function store(Request $request)
{
    $is_automatic = filter_var($request->input('is_automatic_favorite', false), FILTER_VALIDATE_BOOLEAN);

    $rules = [
        'recipient_id'   => 'required|exists:users,id',
        'article_id'     => 'required|exists:articles,id',
        'content'        => 'nullable|string|max:2000',
        'attachment'     => 'nullable|array|max:5',
        'attachment.*'   => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5048',
    ];

    $validated = $request->validate($rules);

    if ($is_automatic) {
        $articleName = Article::find($validated['article_id'])?->name ?? 'cet article';
        $validated['content'] = "Bonjour,\n\nJe voulais vous informer que votre article '{$articleName}' m'intéresse beaucoup et que je l'ai ajouté à mes favoris.";
    }

    if (
        !$is_automatic &&
        blank($request->input('content')) &&
        !$request->hasFile('attachment')
    ) {
        return response()->json([
            'success' => false,
            'error' => 'Veuillez saisir un message ou joindre un fichier.'
        ], 422);
    }

    DB::beginTransaction();

    try {
        $sender = Auth::user();
        $recipient = User::find($validated['recipient_id']);
        $article = Article::find($validated['article_id']);

        if (!$sender || !$recipient || !$article) {
            throw new \Exception('Sender, recipient, or article not found.');
        }

        if (!$is_automatic && !blank($validated['content'] ?? null)) {
            $scores = $this->perspective->analyzeText($validated['content']);
            $attributesToCheck = ['TOXICITY', 'INSULT', 'SEXUALLY_EXPLICIT', 'THREAT'];
            $problems = [];

            foreach ($attributesToCheck as $attr) {
                $score = $scores[$attr]['summaryScore']['value'] ?? 0;
                if ($score > 0.7) {
                    $problems[] = ucfirst(strtolower(str_replace('_', ' ', $attr))) . " détecté(e)";
                }
            }

            if (!empty($problems)) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'error' => 'Contenu inapproprié détecté : ' . implode(', ', $problems)
                ], 422);
            }

            if ($this->scamDetector->isScam($validated['content'])) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'error' => 'Message suspecté d’être une arnaque. Veuillez reformuler.'
                ], 422);
            }
        }

        $conversation = Conversation::findOrCreateArticleConversation($sender, $recipient, $article);

        if (!$conversation) {
            throw new \Exception('Impossible de trouver ou créer la conversation.');
        }

        $messageData = [
            'conversation_id' => $conversation->id,
            'sender_id'       => $sender->id,
            'recipient_id'    => $recipient->id,
            'article_id'      => $article->id,
            'content'         => !blank($validated['content'] ?? null) ? $validated['content'] : null,
            'read'            => false,
            'attachment_path' => null,
        ];

        if ($request->hasFile('attachment')) {
            $paths = [];

            foreach ($request->file('attachment') as $file) {
                if ($file && $file->isValid()) {
                    $paths[] = $file->store('attachments', 'public');
                }
            }

            if (!empty($paths)) {
                $messageData['attachment_path'] = json_encode($paths);
            }
        }

        $message = Message::create($messageData);

        $conversation->messages()
            ->where('recipient_id', Auth::id())
            ->where('sender_id', $recipient->id)
            ->where('read', false)
            ->update(['read' => true]);

        DB::commit();

        $message->load('sender', 'conversation', 'article');

        $attachments = $message->attachment_path ? json_decode($message->attachment_path, true) : [];
        $attachmentUrls = array_map(fn($path) => Storage::url($path), $attachments);

        NewMessage::dispatch($message, $conversation);

        try {
            $recipient->notify(
                (new MessageReceived($message))
                    ->delay(now()->addSeconds(10))
            );
        } catch (\Exception $notificationException) {
            Log::error("Échec notification message {$message->id}: " . $notificationException->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'sender_id' => $message->sender_id,
                'sender' => [
                    'id' => $message->sender->id,
                    'name' => $message->sender->name,
                ],
                'content' => $message->content,
                'read' => $message->read,
                'created_at' => $message->created_at->toIso8601String(),
                'created_at_formatted' => 'À l’instant',
                'attachment_urls' => $attachmentUrls,
            ]
        ], 201);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("Erreur envoi message (Article): " . $e->getMessage(), [
            'trace' => $e->getTraceAsString()
        ]);

        return response()->json([
            'success' => false,
            'error' => 'Erreur lors de l\'envoi du message. ' . $e->getMessage()
        ], 500);
    }
}


    public function handleTypingEvent(Request $request)
    {
        $request->validate([
            'article_id' => 'sometimes|exists:articles,id', // article_id ou echange_id sont requis
            'echange_id' => 'sometimes|exists:echanges,id',
            'recipient_id' => 'required|exists:users,id',
            'is_typing' => 'required|boolean',
        ]);

        $currentUser = Auth::user();
        $recipient = User::find($request->input('recipient_id'));
        $conversation = null;

        if ($request->has('article_id')) {
            $article = Article::find($request->input('article_id'));
            $conversation = Conversation::findOrCreateArticleConversation($currentUser, $recipient, $article);
        } elseif ($request->has('echange_id')) {
            $echange = Echange::find($request->input('echange_id'));
            $conversation = Conversation::findOrCreateExchangeConversation($currentUser, $recipient, $echange);
        }

        if (!$conversation) {
            return response()->json(['error' => 'Conversation not found or type not specified.'], 404);
        }

    broadcast(new UserTyping($conversation->id, $currentUser->id, $currentUser->name, $request->input('is_typing')))->toOthers();

        return response()->json(['status' => 'Typing event broadcasted']);
    }


    public function showConversation(Conversation $conversation)
    {
        $currentUser = Auth::user();
        if (!$currentUser) {
            abort(403, 'Non authentifié');
        }

        if ($conversation->user_one_id !== $currentUser->id && $conversation->user_two_id !== $currentUser->id) {
            abort(403, 'Vous n\'avez pas accès à cette conversation.');
        }

        // Marquer les messages reçus par l'utilisateur courant comme lus
        $conversation->messages()
            ->where('recipient_id', $currentUser->id)
            ->where('read', false)
            ->update(['read' => true]);

        $messages = $conversation->messages()
            ->with(['sender', 'recipient', 'article', 'echange']) // Garder 'echange' pour la cohérence
            ->orderBy('created_at')
            ->get();

        $interlocutor = ($conversation->user_one_id == $currentUser->id) ? $conversation->userTwo : $conversation->userOne;
        $article = $conversation->article; // Récupérer l'article directement depuis la conversation

        $offers = [];
        $offer = null;
        if ($article && $interlocutor) {
            $offers = \App\Models\Offer::where('article_id', $article->id) // Assurez-vous d'importer le modèle Offer
                ->where('user_id', $interlocutor->id)
                ->get();
            $offer = $offers->sortByDesc('created_at')->first();
        }

        $transaction = null;
        if ($offer) {
            $transaction = \App\Models\Transaction::where('offer_id', $offer->id)->first();
        } elseif ($article) {
            $transaction = \App\Models\Transaction::where('article_id', $article->id)
                ->where('buyer_id', $interlocutor->id)
                ->latest()
                ->first();
        }

        return view('messages.show', [
            'conversation' => $conversation,
            'messages' => $messages,
            'interlocutor' => $interlocutor,
            'article' => $article,
            'offers' => $offers,
            'offer' => $offer,
            'currentUser' => $currentUser,
            'transaction' => $transaction,
        ]);
    }

    public function getOrCreateConversationAndRedirect(User $user, Article $article)
    {
        $currentUser = Auth::user();

        if ($currentUser->id === $user->id) {
            return redirect()->route('messages.conversation')->with('info', 'Vous ne pouvez pas démarrer une conversation avec vous-même.');
        }

        $conversation = Conversation::findOrCreateArticleConversation($currentUser, $user, $article);

        if ($conversation) {
            return redirect()->route('messages.show_conversation', $conversation->id);
        }

        return redirect()->back()->with('error', 'Impossible d\'ouvrir la conversation.');
    }

    public function show(Request $request, Message $message)
    {
        if (!Auth::user()->is($message->sender) && !Auth::user()->is($message->recipient)) {
            abort(403);
        }
        return view('messages.single_message', compact('message'));
    }

    public function edit(Message $message)
    {
        return view('messages.edit', compact('message'));
    }

    public function update(Request $request, Message $message)
    {
        $message->update($request->validate(['content' => 'required|string']));
        return redirect()->route('messages.show', $message->id)->with('success', 'Message updated!');
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return back()->with('success', 'Message deleted!');
    }

   public function getLatestMessagesForArticle(Request $request, Article $article)
{
    $interlocutorId = $request->query('interlocutor_id');
    $lastMessageId = $request->query('last_message_id');

    $currentUser = Auth::user();

    if (!$interlocutorId) {
        return response()->json([
            'success' => false,
            'error' => 'Paramètre interlocutor_id manquant.'
        ], 400);
    }

    $recipient = User::find($interlocutorId);
    if (!$recipient) {
        return response()->json([
            'success' => false,
            'error' => 'Destinataire non trouvé.'
        ], 404);
    }

    $conversation = Conversation::findOrCreateArticleConversation($currentUser, $recipient, $article);

    if (!$conversation) {
        return response()->json([
            'success' => false,
            'error' => 'Impossible de trouver ou créer la conversation.'
        ], 404);
    }

    if (Auth::id() !== $conversation->user_one_id && Auth::id() !== $conversation->user_two_id) {
        return response()->json([
            'success' => false,
            'error' => 'Accès non autorisé à cette conversation.'
        ], 403);
    }

    $query = $conversation->messages()->with('sender');

    if ($lastMessageId) {
        $messages = $query->where('id', '>', $lastMessageId)
            ->orderBy('created_at', 'asc')
            ->get();
    } else {
        $messages = $query->orderBy('created_at', 'desc')
            ->take(5)
            ->get()
            ->sortBy('created_at')
            ->values();
    }

    $conversation->messages()
        ->where('recipient_id', Auth::id())
        ->whereIn('id', $messages->pluck('id'))
        ->where('read', false)
        ->update(['read' => true]);

    $readIds = $conversation->messages()
        ->where('sender_id', Auth::id())
        ->where('read', true)
        ->pluck('id');

    return response()->json([
        'success' => true,
        'messages' => $messages->map(function ($message) {
            $attachments = [];

            if (!empty($message->attachment_path)) {
                $decoded = json_decode($message->attachment_path, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    $attachments = $decoded;
                } else {
                    $attachments = [$message->attachment_path];
                }
            }

            return [
                'id' => $message->id,
                'sender' => [
                    'id' => $message->sender->id,
                    'name' => $message->sender->name
                ],
                'sender_id' => $message->sender_id,
                'content' => $message->content,
                'attachment_urls' => array_map(fn ($path) => Storage::url($path), $attachments),
                'created_at' => $message->created_at->toIso8601String(),
                'created_at_formatted' => $message->created_at->format('H:i'),
                'read' => (bool) $message->read,
            ];
        })->values(),
        'read_ids' => $readIds,
        'last_message_id' => $messages->isNotEmpty() ? $messages->last()->id : null,
    ]);
}

    public function exchangeConversationList()
    {
        $user = Auth::user();
        if (!$user) {
            abort(403, 'Non authentifié');
        }
        $conversations = Conversation::where(function ($query) use ($user) {
            $query->where('user_one_id', $user->id)
                ->orWhere('user_two_id', $user->id);
        })
            ->whereNotNull('echange_id')
            ->with(['echange.photos', 'userOne', 'userTwo', 'messages' => function ($query) {
                $query->latest()->limit(1);
            }])
            ->get();
        $processedConversations = $conversations->map(function ($conversation) use ($user) {
            $interlocutor = ($conversation->user_one_id == $user->id)
                ? $conversation->userTwo
                : $conversation->userOne;

            $latestMessage = $conversation->messages->first();

            return (object) [
                'id' => $conversation->id,
                'echange' => $conversation->echange,
                'latest_message' => $latestMessage,
                'interlocutor' => $interlocutor,
                'unread_count' => $conversation->messages()
                    ->where('recipient_id', $user->id)
                    ->where('read', false)
                    ->count(),
            ];
        })->filter(function ($conv) {
            return $conv->echange !== null;
        })->sortByDesc(function ($conv) {
            return $conv->latest_message ? $conv->latest_message->created_at : now();
        });
        return view('messages.conversation', ['processedConversations' => $processedConversations, 'type' => 'echange']);
    }

    public function exchangeStore(Request $request) // Suppression des services injectés ici
    {
        $validated = $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'echange_id' => 'required|exists:echanges,id',
           'content' => 'required_without:attachment_path|string|nullable|max:2000',
    'attachment_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5048',
        ]);

        DB::beginTransaction(); // Déplacé au début

        try {
            $sender = Auth::user();
            $recipient = User::find($validated['recipient_id']);
            $echange = Echange::find($validated['echange_id']);

            if (!$sender || !$recipient || !$echange) {
                throw new \Exception('Sender, recipient, or exchange not found.');
            }

            // Analyse du contenu pour détecter les arnaques et le contenu inapproprié
            if (!empty($validated['content'])) {
                $scores = $this->perspective->analyzeText($validated['content']);
                $attributesToCheck = ['TOXICITY', 'INSULT', 'SEXUALLY_EXPLICIT', 'THREAT'];
                $problems = [];

                foreach ($attributesToCheck as $attr) {
                    $score = $scores[$attr]['summaryScore']['value'] ?? 0;
                    if ($score > 0.7) {
                        $problems[] = ucfirst(strtolower(str_replace('_', ' ', $attr))) . " détecté(e)";
                    }
                }

                if (!empty($problems)) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'error' => 'Contenu inapproprié détecté : ' . implode(', ', $problems)
                    ], 422);
                }

                if ($this->scamDetector->isScam($validated['content'])) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'error' => 'Message suspecté d’être une arnaque. Veuillez reformuler.'
                    ], 422);
                }
            }

            $conversation = Conversation::findOrCreateExchangeConversation($sender, $recipient, $echange);

            if (!$conversation) {
                throw new \Exception('Impossible de créer ou trouver la conversation d\'échange.');
            }

            $messageData = [
                'conversation_id' => $conversation->id,
                'sender_id' => $sender->id,
                'recipient_id' => $recipient->id,
                'echange_id' => $echange->id,
                'content' => $validated['content'] ?? null,
                'read' => false
            ];

            if ($request->hasFile('attachment_path')) {
                $messageData['attachment_path'] = $request->file('attachment_path')
                    ->store('attachments', 'public');
            } else {
                if (empty($validated['content'])) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'error' => 'Un message ne peut pas être vide.'
                    ], 422);
                }
            }

            $message = Message::create($messageData);

            $conversation->messages()
                ->where('recipient_id', Auth::id())
                ->where('sender_id', $recipient->id)
                ->where('read', false)
                ->update(['read' => true]);

            DB::commit();

   $message->load('sender', 'conversation', 'echange');

Log::debug('Message data before notification:', [
    'message_id' => $message->id,
    'echange_id_on_message' => $message->echange_id,
    'echange_loaded_id' => $message->echange->id ?? 'NULL',
    'echange_loaded_name' => $message->echange->name ?? 'NULL' // Ou titre
]);

$recipient->notify(
    (new MessageReceived($message))
        ->delay(now()->addSeconds(10))
);

         return response()->json([
    'success' => true, 
    'message' => $message->load('sender') 
]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Erreur envoi message (Exchange): " . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'success' => false,
                'error' => 'Erreur lors de l\'envoi du message. ' . $e->getMessage()
            ], 500);
        }
    }

  public function showExchangeConversation(Conversation $conversation)
    {
        $currentUser = Auth::user();
        
        // 1. Vérifications d'accès et d'authenticité
        if (!$currentUser || ($conversation->user_one_id !== $currentUser->id && $conversation->user_two_id !== $currentUser->id)) {
            abort(403, 'Accès non autorisé à cette conversation.');
        }

        if (!$conversation->echange_id) {
            abort(404, 'Cette conversation n\'est pas liée à un échange.');
        }

        // 2. Marquer les messages comme lus
        $conversation->messages()
            ->where('recipient_id', $currentUser->id)
            ->where('read', false)
            ->update(['read' => true]);

        // 3. Définir l'élément et l'interlocuteur
        $item = $conversation->echange()->with(['photos', 'user', 'reservations'])->first(); // L'objet Echange
        $itemType = 'echange';
        $interlocutor = ($conversation->user_one_id == $currentUser->id) ? $conversation->userTwo : $conversation->userOne;
$echange = $conversation->echange()->with(['photos', 'user', 'reservations'])->first();
        // 4. Charger et trier les messages et les offres d'échange
        $messagesCollection = $conversation->messages()->get();
        $offresCollection = $conversation->offresEchange()->with(['proposeur', 'echangePropose'])->get();
      $allConversationItems = $messagesCollection
    ->concat($offresCollection)
    ->sortBy(fn($item) => $item->created_at->timestamp)  // ✅ timestamp pour éviter les comparaisons de string Carbon
    ->values();

        // 5. Préparation des données spécifiques à l'ÉCHANGE
        $viewData = [
            'conversation' => $conversation,
            'messages' => $allConversationItems,
            'interlocutor' => $interlocutor,
           'item' => $echange,
           'itemType' => 'echange',
            'currentUser' => $currentUser,
            'echange' => $echange,
            // Initialisation/Calcul des variables spécifiques
            'showLeaveAvisButton' => false,
            'userToRate' => null,
            'avisAlreadyLeft' => false,
            'offresRecuesEnAttente' => collect(),
            'reservationRequestsRecuesEnAttente' => collect(),
            'userHasPendingOffer' => false,
            'userAcceptedOffer' => null,
            'userHasPendingReservation' => false,
            'isEchangeReservedOrExchanged' => in_array($item->status, [EchangeStatus::RESERVED, EchangeStatus::EXCHANGED, EchangeStatus::SOLD]),
        ];

     // Logique de notation (Avis)

if ($item->status === EchangeStatus::SOLD || 
    $item->status === EchangeStatus::EXCHANGED || 
    $item->status === EchangeStatus::COMPLETED) {

    if ($currentUser->id === $item->user_id) {
        $viewData['userToRate'] = $interlocutor;
    } else {
        $viewData['userToRate'] = $item->user;
    }

    if ($viewData['userToRate']) {
        $viewData['avisAlreadyLeft'] = Avis::where('author_id', $currentUser->id)
            ->where('user_id', $viewData['userToRate']->id)
            ->where('echange_id', $item->id)
            ->exists();

        // Le bouton ne s'affiche que si l'avis n'a pas encore été laissé
        $viewData['showLeaveAvisButton'] = !$viewData['avisAlreadyLeft'];
    }
}

        // Logique des offres et réservations
        if ($currentUser->id === $item->user_id) {
            $viewData['offresRecuesEnAttente'] = OffreEchange::where('echange_cible_id', $item->id)
                ->where('receveur_id', $currentUser->id)
                ->where('status', OffreEchangeStatus::PENDING->value)
                ->with(['proposeur', 'echangePropose'])
                ->get();

            $viewData['reservationRequestsRecuesEnAttente'] = ReservationRequest::where('owner_id', $currentUser->id)
                ->where('echange_id', $item->id)
                ->where('status', ReservationRequestStatus::PENDING->value)
                ->with('requester')
                ->get();
        } else {
            $viewData['userHasPendingOffer'] = OffreEchange::where('proposeur_id', $currentUser->id)
                ->where('echange_cible_id', $item->id)
                ->where('status', OffreEchangeStatus::PENDING->value)
                ->exists();

            $viewData['userAcceptedOffer'] = OffreEchange::where('proposeur_id', $currentUser->id)
                ->where('echange_cible_id', $item->id)
                ->where('status', OffreEchangeStatus::ACCEPTED->value)
                ->first();

            $viewData['userHasPendingReservation'] = ReservationRequest::where('requester_id', $currentUser->id)
                ->where('echange_id', $item->id)
                ->where('status', ReservationRequestStatus::PENDING->value)
                ->exists();
        }

        return view('messages.showexchange', $viewData);
    }
public function getLatestMessagesForExchange(Request $request, Echange $echange)
{
    $currentUser    = Auth::user();
    $interlocutorId = $request->query('interlocutor_id');

    // ✅ On reçoit un timestamp au lieu d'un ID
    $lastTimestamp = $request->query('last_timestamp', '1970-01-01 00:00:00');

    $recipient    = User::findOrFail($interlocutorId);
    $conversation = Conversation::findOrCreateExchangeConversation($currentUser, $recipient, $echange);

    // ✅ Filtrer par created_at sur chaque table séparément
    $newMessages = $conversation->messages()
        ->where('created_at', '>', $lastTimestamp)
        ->with('sender')
        ->get();

    $newOffres = $conversation->offresEchange()
        ->where('created_at', '>', $lastTimestamp)
        ->with(['proposeur', 'echangePropose'])
        ->get();

    $combined = $newMessages
        ->concat($newOffres)
        ->sortBy(fn($item) => $item->created_at->timestamp)
        ->values();

    // Marquer comme lus
    if ($newMessages->isNotEmpty()) {
        $conversation->messages()
            ->where('recipient_id', $currentUser->id)
            ->where('read', false)
            ->whereIn('id', $newMessages->pluck('id'))
            ->update(['read' => true]);
    }

    return response()->json([
        'success' => true,
        'items'   => $combined->map(function ($item) {
            $isMessage = $item instanceof Message;
            return [
                'id'                  => $item->id,
                'type'                => $isMessage ? 'message' : 'offre',
                'sender_id'           => $isMessage ? $item->sender_id : $item->proposeur_id,
                'content'             => $isMessage ? $item->content : $item->message,
                'created_at_formatted'=> $item->created_at->format('H:i'),
                // ✅ On renvoie le timestamp ISO pour le prochain appel
                'created_at'          => $item->created_at->toIso8601String(),
                'status'              => !$isMessage ? $item->status->value : null,
                'attachment_url'      => ($isMessage && $item->attachment_path)
                                            ? Storage::url($item->attachment_path)
                                            : null,
            ];
        }),
        // ✅ On renvoie le timestamp du dernier élément
        'last_timestamp' => $combined->isNotEmpty()
            ? $combined->last()->created_at->toIso8601String()
            : $lastTimestamp,
    ]);
}
    /**
     * Affiche la conversation liée à un Don.
     */
protected function donationConversationList($user)
{
    $conversations = Conversation::where(function ($query) use ($user) {
        $query->where('user_one_id', $user->id)
            ->orWhere('user_two_id', $user->id);
    })
        ->whereNotNull('donation_id') // Filtrer sur les dons
        ->with(['donation.photos', 'userOne', 'userTwo', 'messages' => function ($query) {
            $query->latest()->limit(1);
        }])
        ->get();

    $processedConversations = $conversations->map(function ($conversation) use ($user) {
        $interlocutor = ($conversation->user_one_id == $user->id)
            ? $conversation->userTwo
            : $conversation->userOne;

        $latestMessage = $conversation->messages->first();

        // Ajout d'une propriété 'type' pour l'affichage dans la vue
        return (object) [
            'id' => $conversation->id,
            'item' => $conversation->donation, // Renommé 'donation' en 'item' pour la fusion
            'item_type' => 'donation',        // Type explicite
            'latest_message' => $latestMessage,
            'interlocutor' => $interlocutor,
            'unread_count' => $conversation->messages()
                ->where('recipient_id', $user->id)
                ->where('read', false)
                ->count(),
        ];
    })->filter(function ($conv) {
        return $conv->item !== null;
    })->sortByDesc(function ($conv) {
        return $conv->latest_message ? $conv->latest_message->created_at : now();
    });

    return  view('messages.conversation', [
        'processedConversations' => $processedConversations,
        'type' => 'donation' 
    ]);
}
public function donationStore(Request $request, Donation $donation)
{
    $validated = $request->validate([
        'recipient_id' => 'required|exists:users,id',
        'content' => 'nullable|string|max:2000',
        'attachment_files' => 'nullable|array',
        'attachment_files.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5048',
    ]);

    if (blank($request->input('content')) && !$request->hasFile('attachment_files')) {
        return response()->json([
            'success' => false,
            'error' => 'Message ou pièce jointe requis'
        ], 422);
    }

    try {
        Log::debug('donationStore start', [
            'donation_id' => $donation->id,
            'sender_id' => Auth::id(),
            'recipient_id' => $validated['recipient_id'] ?? null,
        ]);

        $sender = Auth::user();
        $recipient = User::find($validated['recipient_id']);

        if (!$sender || !$recipient) {
            throw new \Exception('Utilisateur introuvable');
        }

        $conversation = Conversation::findOrCreateDonationConversation($sender, $recipient, $donation);

        $messageData = [
            'conversation_id' => $conversation->id,
            'sender_id' => $sender->id,
            'recipient_id' => $recipient->id,
            'donation_id' => $donation->id,
            'content' => $validated['content'] ?? null,
            'read' => false,
            'attachment_path' => null,
        ];

        if ($request->hasFile('attachment_files')) {
            $paths = [];

            foreach ($request->file('attachment_files') as $file) {
                if ($file && $file->isValid()) {
                    $paths[] = $file->store('attachments', 'public');
                }
            }

            if (!empty($paths)) {
                $messageData['attachment_path'] = json_encode($paths);
            }
        }

        $message = Message::create($messageData);

        $conversation->messages()
            ->where('recipient_id', $sender->id)
            ->where('read', false)
            ->update(['read' => true]);

        dispatch(function () use ($recipient, $message) {
            try {
                $recipient->notify(new MessageReceived($message));
            } catch (\Exception $notificationException) {
                Log::error("Erreur notification message don {$message->id}: " . $notificationException->getMessage());
            }
        })->afterResponse();

        Log::debug('donationStore success', [
            'donation_id' => $donation->id,
            'conversation_id' => $conversation->id,
            'message_id' => $message->id,
        ]);

        return response()->json([
            'success' => true,
            'conversation_id' => $conversation->id,
            'message' => [
                'id' => $message->id,
                'content' => $message->content,
                'created_at_formatted' => $message->created_at->format('H:i'),
                'read' => $message->read,
                'sender_id' => $message->sender_id,
                'sender' => [
                    'name' => $sender->name,
                ],
                'attachment_urls' => $message->attachment_path
                    ? json_decode($message->attachment_path, true)
                    : [],
            ]
        ]);
    } catch (\Exception $e) {
        Log::error("Erreur message don: " . $e->getMessage());

        return response()->json([
            'success' => false,
            'error' => 'Erreur serveur'
        ], 500);
    }
}

  public function showDonationConversation(Conversation $conversation)
    {
        $currentUser = Auth::user();
        
        // 1. Vérifications d'accès et d'authenticité (inchangé)
        if (!$currentUser || ($conversation->user_one_id !== $currentUser->id && $conversation->user_two_id !== $currentUser->id)) {
            abort(403, 'Accès non autorisé à cette conversation.');
        }
        if (!$conversation->donation_id) {
            abort(404, 'Cette conversation n\'est pas liée à un don.');
        }

        // 2. Marquer les messages comme lus (inchangé)
        $conversation->messages()
            ->where('recipient_id', $currentUser->id)
            ->where('read', false)
            ->update(['read' => true]);

        // 3. Définir l'élément et l'interlocuteur (inchangé)
     $item = $conversation->donation()
    ->with(['photos', 'user', 'reserver']) // ← OBLIGATOIRE
    ->firstOrFail();
        $itemType = 'donation';
        $interlocutor = ($conversation->user_one_id == $currentUser->id) ? $conversation->userTwo : $conversation->userOne;

        // 4. Charger les messages (inchangé)
        $messagesCollection = $conversation->messages()->get();
        // Pour une conversation de don, $allConversationItems ne contiendra que des Messages
        $allConversationItems = $messagesCollection->sortBy('created_at')->values();

        // 5. Logique spécifique aux dons :
        // Déterminer si l'utilisateur courant est le propriétaire de l'objet Don.
        $isOwner = $currentUser->id === $item->user_id;
        
        // Exemple d'action pour le propriétaire (si le don est encore disponible)
        $donationAction = null;
        // Supposons que 'AVAILABLE' soit le statut par défaut pour un Don
        if ($isOwner && $item->status === ArticleStatus::AVAILABLE) {
       $donationAction = [
               'text' => 'Marquer comme réservé',
                 'route' => route('donations.reserve', $item->id), // À implémenter
               'method' => 'POST',
              'class' => 'btn-warning'
             ];
        }
    Log ::debug('Donation Conversation View Data:', [
        'isOwner' => $isOwner,
        'donationAction' => $donationAction,
        'status' => $item->status,
    ]);

        // 6. Préparation des données pour la vue
        $viewData = [
            'conversation' => $conversation,
            'messages' => $allConversationItems,
            'interlocutor' => $interlocutor,
            'item' => $item, 
            'itemType' => $itemType, 
            'currentUser' => $currentUser,
            
            // Variables d'échange initialisées à des valeurs neutres
            'showLeaveAvisButton' => false,
            'userToRate' => null,
            'avisAlreadyLeft' => false,
            'offresRecuesEnAttente' => collect(), // Toujours vide pour un don
            'reservationRequestsRecuesEnAttente' => collect(), // Toujours vide pour un don
            'userHasPendingOffer' => false,
            'userAcceptedOffer' => null,
            'userHasPendingReservation' => false,
            'isItemReservedOrExchanged' => false,
            
            // Variable spécifique au Don pour les actions ou informations
            'isDonationOwner' => $isOwner,
            'donationAction' => $donationAction,
        ];

        return view('messages.show_donation', $viewData); 
    }

    public function getOrCreateExchangeConversationAndRedirect(User $user, Echange $echange)
    {
        $currentUser = Auth::user();

        if ($currentUser->id === $user->id) {
            return redirect()->route('messages.exchange_conversation')->with('info', 'Vous ne pouvez pas démarrer une conversation avec vous-même.');
        }

        $conversation = Conversation::findOrCreateExchangeConversation($currentUser, $user, $echange);

        if ($conversation) {
            return redirect()->route('messages.show_exchange_conversation', $conversation->id);
        }

        return redirect()->back()->with('error', 'Impossible d\'ouvrir la conversation d\'échange.');
    }

public function conversationIndex()
{
    $user = Auth::user();
    if (!$user) abort(403);

    // ── ARTICLES ──────────────────────────────────────────────
    $articleConversations = Conversation::where(function ($q) use ($user) {
            $q->where('user_one_id', $user->id)->orWhere('user_two_id', $user->id);
        })
        ->whereNotNull('article_id')
        ->with([
            'article.photos',
            'userOne',
            'userTwo',
            // ✅ On trie explicitement par created_at DESC avant le limit
            'messages' => fn($q) => $q->orderBy('created_at', 'desc')->limit(1),
        ])
        ->get();

    $processedArticleConversations = $articleConversations
        ->map(fn($c) => (object)[
            'id'             => $c->id,
            'item'           => $c->article,
            'item_type'      => 'article',
            'interlocutor'   => $c->user_one_id == $user->id ? $c->userTwo : $c->userOne,
            'latest_message' => $c->messages->first(),
            // ✅ Une seule requête agrégée au lieu d'une par conversation
            'unread_count'   => $c->messages()
                                   ->where('recipient_id', $user->id)
                                   ->where('read', false)
                                   ->count(),
        ])
        ->filter(fn($c) => $c->item && $c->interlocutor)
        // ✅ Conversations sans message envoyées à la fin, pas en tête
        ->sortByDesc(fn($c) => optional($c->latest_message)->created_at?->timestamp ?? 0)
        ->values();

    // ── ÉCHANGES + DONS ───────────────────────────────────────
    $exchangeDonConversations = Conversation::where(function ($q) use ($user) {
            $q->where('user_one_id', $user->id)->orWhere('user_two_id', $user->id);
        })
        ->where(function ($q) {
            $q->whereNotNull('echange_id')->orWhereNotNull('donation_id');
        })
        ->with([
            'echange.photos',
            'donation.photos',
            'userOne',
            'userTwo',
            // ✅ Même correction ici
            'messages' => fn($q) => $q->orderBy('created_at', 'desc')->limit(1),
        ])
        ->get();

    $processedExchangeDonConversations = $exchangeDonConversations
        ->map(function ($c) use ($user) {
            if ($c->echange_id) {
                $item  = $c->echange;
                $type  = 'echange';
                $icon  = 'arrow-repeat';
                $color = 'warning';
            } else {
                $item  = $c->donation;
                $type  = 'donation';
                $icon  = 'gift';
                $color = 'danger';
            }

            return (object)[
                'id'             => $c->id,
                'item'           => $item,
                'item_type'      => $type,
                'icon'           => $icon,
                'color'          => $color,
                'interlocutor'   => $c->user_one_id == $user->id ? $c->userTwo : $c->userOne,
                'latest_message' => $c->messages->first(),
                'unread_count'   => $c->messages()
                                       ->where('recipient_id', $user->id)
                                       ->where('read', false)
                                       ->count(),
            ];
        })
        ->filter(fn($c) => $c->item && $c->interlocutor)
        // ✅ Même logique de tri
        ->sortByDesc(fn($c) => optional($c->latest_message)->created_at?->timestamp ?? 0)
        ->values();

    $activeTab = request('tab', 'article');

    return view('messages.conversation_index', [
        'articleConversations'      => $processedArticleConversations,
        'exchangeDonConversations'  => $processedExchangeDonConversations,
        'activeTab'                 => $activeTab,
    ]);
}
public function latestDonationMessages(Donation $donation, Request $request)
{
    $lastId = $request->get('last_id', 0);
    $currentUserId = Auth::id(); // Assurez-vous d'avoir l'utilisateur actuel

     // Marquer comme lues tous les messages reçus avant de récupérer les nouveaux
    Message::where('donation_id', $donation->id)
        ->where('recipient_id', $currentUserId)
        ->where('read', false)
        ->update(['read' => true]);
    // 1. Récupérer les NOUVEAUX messages (reçus ou envoyés)
    $newMessages = Message::where('donation_id', $donation->id)
        ->where('id', '>', $lastId)
        ->with('sender')
        ->oldest('id')
        ->get();

    // 2. Récupérer les messages ENVOYÉS qui viennent d'être lus (ceux qui étaient non lus)
    // On suppose que votre table Messages a une colonne 'read'
  $readMessageIds = Message::where('donation_id', $donation->id)
        ->where('sender_id', $currentUserId)
        ->where('read', true)
        ->pluck('id')
        ->toArray();

    // 3 Mapping des nouveaux messages
    $messages = $newMessages->map(function ($msg) {
        $createdAt = $msg->created_at
         ?$msg->created_at->toIso8601String()
         : now()->toIso8601String();

        return [
            'id' => $msg->id,
            'content' => $msg->content,
            'created_at' => $createdAt, 
            'sender_id' => $msg->sender_id, // IMPORTANT: utilisé par appendMessage
            'read' => $msg->read,
            'sender' => ['id' => $msg->sender_id, 'name' => $msg->sender->name],
            'attachment_urls' => $msg->attachment_path ? json_decode($msg->attachment_path, true) : null,
        ];
    });

    return response()->json([
        'messages' => $messages,
        'read_ids' => $readMessageIds, // 🥇 Renvoyer les IDs des messages LUS
    ]);
}

    
}