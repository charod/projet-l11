{{-- resources/views/notifications/index.blade.php --}}

@extends('layouts.app2') {{-- Adaptez à votre layout principal --}}

@section('content')
<div class="container mt-4">
    <h1 class="mb-4">Toutes mes Notifications</h1>

   <div class="d-flex justify-content-end mb-3">
    <form action="{{ route('notifications.markAllAsRead') }}" method="POST">
        @csrf
        
        @method('PATCH')  <button type="submit" class="btn btn-sm btn-outline-primary">Marquer tout comme lu</button>
    </form>
</div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="list-group">
        @forelse ($notifications as $notification)
            @php
                $route = '#';
                $icon = 'fas fa-info-circle';
                $messageText = '';
                $bgColor = 'bg-primary'; // Couleur par défaut

                // Récupération des données spécifiques à la notification
                $data = $notification->data;

                // Construction du lien et du texte en fonction du type de notification
                if ($notification->type === 'App\Notifications\MessageReceived') {
                    $conversationId = $notification->conversation_id; // déjà attaché dans le contrôleur
                    $conversationRouteName = $notification->conversation_route_name; // déjà attaché

                    if ($conversationId && $conversationRouteName) {
                         $route = route($conversationRouteName, ['conversation' => $conversationId]);
                    }

                    if ($notification->message_type === 'article_message') {
                        $icon = 'fas fa-comment-alt';
                        $messageText = 'Nouveau message de ' . ($data['sender_name'] ?? 'Inconnu') . '  l\'article : ' . ($data['article_name'] ?? 'N/A');
                    } elseif ($notification->message_type === 'echange_message') {
                        $icon = 'fas fa-exchange-alt';
                        $messageText = 'Nouveau message de ' . ($data['sender_name'] ?? 'Inconnu') . '  l\'échange : ' . ($data['echange_name'] ?? 'N/A');
                        $bgColor = 'bg-info'; // Pour différencier visuellement
                    } else { // general_message
                        $icon = 'fas fa-envelope';
                        $messageText = 'Nouveau message de ' . ($data['sender_name'] ?? 'Inconnu');
                    }
                }
                elseif ($notification->type === 'App\Notifications\NewDisputeNotification') {
                    $route = route('disputes.show', $data['dispute_id']);
                    $icon = 'fas fa-exclamation-triangle';
                    $bgColor = 'bg-warning';
                    $messageText = 'Nouveau litige créé : ' . ($data['dispute_subject'] ?? 'N/A');
                } elseif ($notification->type === 'App\Notifications\DisputeResolvedNotification') {
                    $route = route('disputes.show', $data['dispute_id']);
                    $icon = 'fas fa-check-circle';
                    $bgColor = 'bg-success';
                    $messageText = 'Litige résolu : ' . ($data['dispute_subject'] ?? 'N/A');
                }
                // Ajoutez ici d'autres types de notifications avec leur logique
                else {
                    $messageText = $data['message'] ?? 'Notification inconnue'; // Message générique si le type n'est pas géré
                }
            @endphp

            {{-- Utilisation de la nouvelle route markAsRead pour marquer comme lue en cliquant --}}
            <a href="{{ $route }}"
               class="list-group-item list-group-item-action d-flex align-items-center mb-2
               {{ $notification->read() ? 'text-muted' : 'bg-light fw-bold' }}"
               onclick="event.preventDefault(); document.getElementById('mark-as-read-form-{{ $notification->id }}').submit();">
                <div class="flex-shrink-0 me-3">
                    <div class="icon-circle {{ $bgColor }}">
                        <i class="{{ $icon }} text-white"></i>
                    </div>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1 {{ $notification->read() ? 'text-muted' : 'text-dark' }}">{{ $messageText }}</h5>
                        <small class="{{ $notification->read() ? 'text-muted' : 'text-gray-500' }}">
                            {{ \Carbon\Carbon::parse($notification->created_at)->translatedFormat('d F Y à H:i') }}
                        </small>
                    </div>
                    @if(!$notification->read())
                        <small class="text-primary">Non lue</small>
                    @endif
                </div>
            </a>
            {{-- Formulaire caché pour marquer comme lu via JS --}}
            <form id="mark-as-read-form-{{ $notification->id }}"
                  action="{{ route('notifications.read', $notification->id) }}"
                  method="POST" style="display: none;">
                @csrf
                @method('PATCH')
            </form>
        @empty
            <div class="alert alert-info text-center">Vous n'avez aucune notification pour le moment.</div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $notifications->links() }}
    </div>
</div>
@endsection