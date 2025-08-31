@extends('layouts.app2')

@section('content')
<div class="container mt-5">
    <div class="mb-3 text-end">
    <form action="{{ route('notifications.markAllAsRead') }}" method="POST">
        @csrf
        @method('PATCH')
        <button class="btn btn-sm btn-outline-success shadow-sm">
            <i class="bi bi-check2-all me-1"></i> Tout marquer comme lu
        </button>
    </form>
</div>
    <h2 class="mb-4 text-primary fw-bold">
        <i class="bi bi-bell-fill me-2"></i>Mes notifications
    </h2>

    @if($notifications->isEmpty())
        <div class="alert alert-info fade show shadow-sm" role="alert">
            <i class="bi bi-info-circle me-2"></i>
            Vous n'avez aucune notification pour le moment.
        </div>
    @else
        <ul class="list-group shadow-sm">
            @foreach ($notifications as $notification)
                <li class="list-group-item d-flex justify-content-between align-items-start py-3 position-relative">
                    <div class="ms-2 me-auto">
                        <div class="fw-semibold text-dark">
                            <i class="bi bi-person-circle me-1"></i>
                            {{ $notification->data['sender_name'] ?? 'Expéditeur inconnu' }}
                        </div>
                       <span>
    vous a envoyé un
    @if($notification->conversation_id)
        <a href="{{ route('messages.show_conversation', $notification->conversation_id) }}" class="text-decoration-underline">message</a>.
    @else
        <span class="text-muted">message (non disponible)</span>.
    @endif
</span>

                        <div class="small text-muted mt-1">
                            <i class="bi bi-clock me-1"></i>
                            Reçu le {{ \Carbon\Carbon::parse($notification->created_at)->translatedFormat('d M Y à H:i') }}
                        </div>
                    </div>
                    <div>
                        @if($notification->read_at === null)
                            <form action="{{ route('notifications.markAsRead', $notification->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-primary shadow-sm">
                                    <i class="bi bi-check2-circle me-1"></i>Marquer comme lu
                                </button>
                            </form>
                        @else
                            <span class="badge bg-success rounded-pill px-3 py-2">
                                <i class="bi bi-check2-circle me-1"></i>Lu
                            </span>
                        @endif
                    </div>
                </li>
            @endforeach
        </ul>

        <div class="mt-4 d-flex justify-content-center">
            {{-- La pagination doit être utilisée sur une collection paginée, pas unreadNotifications --}}
            {{ $notifications->links() }}
        </div>
    @endif
</div>
</div>



@endsection

@push('styles')
<style>
    .list-group-item {
        transition: background-color 0.3s ease;
    }
    .list-group-item:hover {
        background-color: #f8f9fa;
    }
</style>
@endpush
