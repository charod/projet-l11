<?php

namespace App\Http\Controllers;

use App\Events\NewMessage;
use App\Events\UserTyping;
use App\Models\Article;
use App\Models\Message;
use App\Models\Offer;
use App\Models\User;
use App\Models\Conversation; // <-- Gardez cet import !
use App\Models\Echange;
use App\Notifications\MessageReceived;
use App\Services\PerspectiveService;
use App\Services\ScamDetector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{
    /**
     * Affiche la liste des conversations de l'utilisateur authentifié.
     * Cette méthode remplace et consolide l'ancienne 'index()' et 'conversation()'.
     * Elle est destinée à la route 'messages.conversation'.
     */
    public function conversationList()
{
    $user = Auth::user();
    if (!$user) {
        abort(403, 'Non authentifié');
    }

    // Récupérer les conversations où l'utilisateur est participant
    $conversations = Conversation::where(function($query) use ($user) {
            $query->where('user_one_id', $user->id)
                  ->orWhere('user_two_id', $user->id);
        })
        ->with(['article.photos', 'userOne', 'userTwo', 
               'messages' => function($query) {
                   $query->latest()->limit(1);
               }])
        ->get();

    $processedConversations = $conversations->map(function ($conversation) use ($user) {
        // Déterminer l'interlocuteur
        $interlocutor = ($conversation->user_one_id == $user->id) 
            ? $conversation->userTwo 
            : $conversation->userOne;

        // Récupérer le dernier message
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
    })->filter(function($conv) {
        // Filtrer les conversations avec article existant
        return $conv->article !== null;
    })->sortByDesc(function($conv) {
        return $conv->latest_message ? $conv->latest_message->created_at : now();
    });

    return view('messages.conversation', compact('processedConversations'));
}

    /**
     * Affiche la vue pour créer un nouveau message.
     * (Typiquement pour initier une conversation depuis une page d'article/profil)
     */
    public function create()
    {
        // Vous devrez passer les articles et utilisateurs si nécessaire
        return view('messages.create');
    }

    /**
     * Stocke un nouveau message dans la conversation appropriée.
     */
    
public function store(Request $request, PerspectiveService $perspective, ScamDetector $scamDetector)
{
    $validated = $request->validate([
        'recipient_id' => 'required|exists:users,id',
        'article_id' => 'required|exists:articles,id',
        'content' => 'required_without:attachment|string|max:2000',
        'attachment_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5048',
    ]);
 // Analyse du contenu pour détecter les arnaques
// Analyse de contenu inapproprié (Perspective API)
if (!empty($validated['content'])) {
    // Analyse avec Perspective API
    try {
        $scores = $perspective->analyzeText($validated['content']);
        $attributesToCheck = ['TOXICITY', 'INSULT', 'SEXUALLY_EXPLICIT', 'THREAT'];
        $problems = [];

        foreach ($attributesToCheck as $attr) {
            $score = $scores[$attr]['summaryScore']['value'] ?? 0;
            if ($score > 0.7) {
                $problems[] = ucfirst(strtolower(str_replace('_', ' ', $attr))) . " détecté(e)";
            }
        }

        if (!empty($problems)) {
            return response()->json([
                'success' => false,
                'error' => 'Contenu inapproprié détecté : ' . implode(', ', $problems)
            ], 422);
        }
    } catch (\Exception $e) {
        Log::error("Erreur Perspective API: " . $e->getMessage());
    }

    // Analyse avec ScamDetector
    if ($scamDetector->isScam($validated['content'])) {
        return response()->json([
            'success' => false,
            'error' => 'Message suspecté d’être une arnaque. Veuillez reformuler.'
        ], 422);
    }
}


    try {
        $sender = Auth::user();
        $recipient = User::find($validated['recipient_id']);
        $article = Article::find($validated['article_id']);

        // Créer ou trouver la conversation
        $conversation = $this->getOrCreateConversationForMessaging($sender, $recipient, $article);

        if (!$conversation) {
            throw new \Exception('Impossible de créer la conversation');
        }
  DB::beginTransaction();
        // Création du message
        $messageData = [
            'conversation_id' => $conversation->id,
            'sender_id' => $sender->id,
            'recipient_id' => $recipient->id,
            'article_id' => $article->id,
            'content' => $validated['content'],
            'read' => false
        ];

        if ($request->hasFile('attachment_path')) {
            $messageData['attachment_path'] = $request->file('attachment_path')
                ->store('attachments', 'public');
        }

      
        
        $message = Message::create($messageData);
          $conversation->messages()
                         ->where('recipient_id', Auth::id()) // Messages reçus par l'utilisateur courant
                         ->where('sender_id', $recipient->id) // Envoyés par l'interlocuteur
                         ->where('read', false)
                         ->update(['read' => true]);
        DB::commit();
        $message->load('sender', 'conversation');
        // Déclenchez l'événement de diffusion
          NewMessage::dispatch($message, $conversation);
        $recipient->notify(
            (new MessageReceived($message))
            ->delay(now()->addSeconds(10))
        );
         // Marquer les messages précédents de l'autre utilisateur comme lus
       

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'content' => $message->content,
                'created_at' => $message->created_at->format('H:i'),
                'sender' => [
                    'id' => $sender->id,
                    'name' => $sender->name
                ],
                'attachment_url' => $message->attachment_url
            ]
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        Log::error("Erreur envoi message: " . $e->getMessage());
        
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
} 
   /**  public function handleTyping(Request $request)
    {
        $validated = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'recipient_id' => 'required|exists:users,id',
            'is_typing' => 'required|boolean',
        ]);

        $user = Auth::user();
        if (!$user) {
            return response()->json(['error' => 'Non authentifié'], 403);
        }
        try{

        // Déclencher l'événement UserTyping
        event(new UserTyping(
            $user->id,
            $user->name,
            $validated['article_id'],
            $validated['recipient_id'],
            $validated['is_typing']
        ));

        return response()->json(['success' => true]);
    } catch (\Exception $e) {
        Log::error("Erreur lors de la gestion de l'événement UserTyping: " . $e->getMessage());
        return response()->json(['error' => 'Erreur interne du serveur'], 500);
    }
    }
    */
 /**
     * Affiche les messages d'une conversation spécifique.
     * Cette méthode est destinée à la route 'messages.show_conversation'.
     */
    public function showConversation(Conversation $conversation) 
    {
        $currentUser = Auth::user();
        if (!$currentUser) {
            abort(403, 'Non authentifié');
        }

        // Vérifier que l'utilisateur fait bien partie de cette conversation
        // (La logique peut varier si vous avez une table pivot conversation_user)
        $isParticipant = $conversation->messages()
                                     ->where(function($query) use ($currentUser) {
                                         $query->where('sender_id', $currentUser->id)
                                               ->orWhere('recipient_id', $currentUser->id);
                                     })->exists();

        if (!$isParticipant) {
            abort(403, 'Vous n\'avez pas accès à cette conversation.');
        }

        // Marquer les messages reçus par l'utilisateur courant comme lus
        $conversation->messages()
                     ->where('recipient_id', $currentUser->id)
                     ->where('read', false)
                     ->update(['read' => true]);

        // Charger tous les messages de cette conversation
        $messages = $conversation->messages()
                                 ->with(['sender', 'recipient', 'article', 'echange'])
                                 ->orderBy('created_at')
                                 ->get();

        // Déterminer l'interlocuteur pour la vue
        $interlocutor = null;
        if ($messages->isNotEmpty()) {
            $firstMessage = $messages->first();
            $interlocutor = ($firstMessage->sender_id == $currentUser->id) ? $firstMessage->recipient : $firstMessage->sender;
        } else {
            // Logique pour trouver l'interlocuteur si la conversation est vide
            // Si vous avez une table pivot conversation_user, ce serait:
            // $interlocutor = $conversation->users->where('id', '!=', $currentUser->id)->first();
            // Sinon, vous pourriez avoir besoin de passer les IDs des participants à la conversation lors de sa création.
        }

        // Récupérer l'article associé à la conversation (si pertinent)
        $article = $messages->isNotEmpty() ? $messages->first()->article : null;

        // Récupérer les offres liées à cet article et à l'interlocuteur
        $offers = [];
        $offer = null;
        if ($article && $interlocutor) {
            $offers = Offer::where('article_id', $article->id)
                            ->where('user_id', $interlocutor->id)
                            ->get();
            $offer = $offers->sortByDesc('created_at')->first();
        }
        // Si vous avez une logique de transaction, vous pouvez la récupérer ici
        $transaction = null; // Placeholder pour une logique de transaction si nécessaire
        if ($offer){
            $transaction  = \App\Models\Transaction::where('offer_id', $offer->id)->first();  
        } elseif ($article) {
            $transaction = \App\Models\Transaction::where('article_id', $article->id)
            ->where('buyer_id', $interlocutor->id)
            ->latest()
            ->first();
        }
        return view('messages.show', [
            'conversation'   => $conversation,
            'messages'       => $messages,
            'interlocutor'   => $interlocutor,
            'article'        => $article,
            'offers'         => $offers,
            'offer'          => $offer,
            'currentUser'    => $currentUser,
            'transaction'    => $transaction, // Passer la transaction si nécessaire
            // Si vous avez une logique de transaction, vous pouvez l'ajouter ici
        ]);
    }

    /**
     * Gère la recherche ou la création d'une conversation.
     * Cette méthode est protégée, donc elle ne doit pas être directement appelée par une route.
     */
    
     public function getOrCreateConversationAndRedirect(User $user, Article $article)
{
    $currentUser = Auth::user();

    if ($currentUser->id === $user->id) {
        return redirect()->route('messages.conversation')->with('info', 'Vous ne pouvez pas démarrer une conversation avec vous-même.');
    }

    $conversation = $this->getOrCreateConversationForMessaging($currentUser, $user, $article);

    if ($conversation) {
        return redirect()->route('messages.show_conversation', $conversation->id);
    }

    return redirect()->back()->with('error', 'Impossible d\'ouvrir la conversation.');
}

    /**
     * Protégé : Trouve une conversation existante entre deux utilisateurs pour un article/échange donné,
     * ou en crée une nouvelle si elle n'existe pas.
     * Retourne l'objet Conversation ou null en cas d'échec.
     *
     * @param \App\Models\User $user1 Le premier utilisateur (généralement l'expéditeur)
     * @param \App\Models\User $user2 Le deuxième utilisateur (généralement le destinataire)
     * @param \App\Models\Article|null $article L'article associé à la conversation (peut être null)
     * @param mixed $echange L'échange associé à la conversation (peut être null)
     * @return \App\Models\Conversation|null
     */
     protected function getOrCreateConversationForMessaging(User $user1, User $user2, Article $article, $offer = null): ?Conversation
    {
        // Trouver une conversation existante pour cet article entre ces utilisateurs
        $conversation = Conversation::where('article_id', $article->id)
            ->where(function($query) use ($user1, $user2) {
                $query->where(function($q) use ($user1, $user2) {
                            $q->where('user_one_id', $user1->id)
                              ->where('user_two_id', $user2->id);
                        })
                        ->orWhere(function($q) use ($user1, $user2) {
                            $q->where('user_one_id', $user2->id)
                              ->where('user_two_id', $user1->id);
                        });
            })
            ->first();

        if (!$conversation) {
            DB::beginTransaction();
            try {
                $conversation = Conversation::create([
                    'user_one_id' => $user1->id,
                    'user_two_id' => $user2->id,
                    'article_id' => $article->id
                ]);

                DB::commit();
                Log::info("Nouvelle conversation créée: {$conversation->id}");
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error("Erreur création conversation: " . $e->getMessage());
                return null;
            }
        }

        return $conversation;
    }


    public function show(Request $request, Message $message) // Utilisation du Model Binding pour Message
    {
        // Vous pouvez ajouter une vérification pour s'assurer que l'utilisateur peut voir ce message
        if (!Auth::user()->is($message->sender) && !Auth::user()->is($message->recipient)) {
            abort(403);
        }
        return view('messages.single_message', compact('message'));
    }

    public function edit(Message $message)
    {
        // Logic to show the form for editing a message
        // Add authorization check
        return view('messages.edit', compact('message'));
    }

    public function update(Request $request, Message $message)
    {
        // Logic to update a specific message
        // Add validation and authorization
        $message->update($request->validate(['content' => 'required|string'])); // Example
        return redirect()->route('messages.show', $message->id)->with('success', 'Message updated!');
    }

    public function destroy(Message $message)
    {
        // Logic to delete a specific message
        // Add authorization
        $message->delete();
        return back()->with('success', 'Message deleted!');
    }

public function getLatestMessages(Request $request, Conversation $conversation = null)
{
    // Si la conversation n'est pas passée directement, on la trouve
    if (!$conversation) {
        $interlocutorId = $request->query('interlocutor_id');
        $articleId = $request->query('article_id');

        if (!$interlocutorId || !$articleId) {
            return response()->json(['success' => false, 'error' => 'Paramètres manquants.'], 400);
        }

        $conversation = $this->getOrCreateConversationForMessaging(Auth::user(), User::find($interlocutorId), Article::find($articleId));
        if (!$conversation) {
            return response()->json(['success' => false, 'error' => 'Impossible de trouver la conversation.'], 404);
        }
    }
    
    if (Auth::id() !== $conversation->user_one_id && Auth::id() !== $conversation->user_two_id) {
        return response()->json(['success' => false, 'error' => 'Accès non autorisé à cette conversation.'], 403);
    }

    $lastMessageId = $request->query('last_message_id');

    $query = $conversation->messages()->with('sender');

    if ($lastMessageId) {
        // Logique pour les nouveaux messages, à partir du dernier ID
        $messages = $query->where('id', '>', $lastMessageId)
                          ->orderBy('created_at', 'asc')
                          ->get();
    } else {
        // Logique pour le premier chargement: on prend les 5 derniers et on les trie
        // CORRECTED: Fetching the last 5 messages and then reversing the collection
        // to ensure correct chronological order for the client.
        $messages = $query->orderBy('created_at', 'desc')
                          ->take(5)
                          ->get()
                          ->sortBy('created_at'); // Assure un ordre chronologique
    }

    // Marquer les messages reçus comme lus
    Message::where('conversation_id', $conversation->id)
        ->where('recipient_id', Auth::id())
        ->where('read', false)
        ->update(['read' => true]);

    return response()->json([
        'success' => true,
        'messages' => $messages->values()->map(function ($message) {
            return [
                'id' => $message->id,
                'sender' => ['id' => $message->sender->id, 'name' => $message->sender->name],
                'content' => $message->content,
                'attachment_url' => $message->attachment_path ? Storage::url($message->attachment_path) : null,
                'created_at_formatted' => $message->created_at->format('H:i'),
                'read' => $message->read,
            ];
        }),
        'last_message_id' => $messages->isNotEmpty() ? $messages->last()->id : null,
    ]);
}
    public function confirmAvailability(Article $article) { /* ... */ }
    public function validateTransactionCode(Article $article) { /* ... */ }
}