<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail du litige</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #4e73df;
            --danger: #e74a3b;
            --danger-light: #f8d7da;
            --danger-dark: #c53030;
            --success: #1cc88a;
            --warning: #f6c23e;
            --gray-100: #f8f9fc;
            --gray-200: #eaecf4;
            --gray-300: #dddfeb;
            --gray-600: #6e707e;
            --gray-800: #5a5c69;
        }
        
        body {
            background-color: var(--gray-100);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            color: var(--gray-800);
        }
        
        .dispute-container {
            max-width: 900px;
        }
        
        .dispute-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        }
        
        .card-header-danger {
            background: linear-gradient(135deg, var(--danger) 0%, var(--danger-dark) 100%);
            border-bottom: none;
            padding: 1.5rem 2rem;
            position: relative;
        }
        
        .card-header-danger::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
        }
        
        .dispute-title {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: -0.02em;
            display: flex;
            align-items: center;
        }
        
        .dispute-icon {
            font-size: 1.75rem;
            margin-right: 1rem;
            background: rgba(255, 255, 255, 0.2);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .card-body {
            padding: 2rem;
            background-color: white;
        }
        
        .dispute-info {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }
        
        .info-item {
            display: flex;
            align-items: center;
            color: var(--gray-600);
            font-size: 0.95rem;
        }
        
        .info-item i {
            margin-right: 0.75rem;
            color: var(--danger);
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }
        
        .divider {
            height: 1px;
            background: linear-gradient(90deg, transparent 0%, var(--gray-300) 50%, transparent 100%);
            margin: 2rem 0;
        }
        
        .messages-container {
            max-height: 450px;
            overflow-y: auto;
            padding-right: 0.5rem;
        }
        
        /* Style de la barre de défilement */
        .messages-container::-webkit-scrollbar {
            width: 6px;
        }
        
        .messages-container::-webkit-scrollbar-track {
            background: var(--gray-100);
            border-radius: 10px;
        }
        
        .messages-container::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 10px;
        }
        
        .messages-container::-webkit-scrollbar-thumb:hover {
            background: var(--gray-400);
        }
        
        .message {
            margin-bottom: 1.5rem;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .message-user {
            display: flex;
            justify-content: flex-end;
        }
        
        .message-other {
            display: flex;
            justify-content: flex-start;
        }
        
        .message-bubble {
            max-width: 75%;
            padding: 1rem 1.25rem;
            border-radius: 18px;
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        
        .message-user .message-bubble {
            background: linear-gradient(135deg, var(--primary) 0%, #3a56c6 100%);
            color: white;
            border-bottom-right-radius: 5px;
        }
        
        .message-other .message-bubble {
            background-color: var(--gray-100);
            color: var(--gray-800);
            border-bottom-left-radius: 5px;
        }
        
        .message-sender {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
        }
        
        .message-content {
            margin-bottom: 0.5rem;
            line-height: 1.5;
        }
        
        .message-time {
            font-size: 0.75rem;
            opacity: 0.8;
            text-align: right;
        }
        
        .message-other .message-time {
            text-align: left;
        }
        
        .reply-form {
            background-color: white;
            border-top: 1px solid var(--gray-200);
            padding: 1.5rem 2rem;
        }
        
        .form-group {
            margin-bottom: 0;
        }
        
        .form-control {
            border-radius: 12px;
            padding: 1rem 1.25rem;
            border: 2px solid var(--gray-200);
            resize: none;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(78, 115, 223, 0.15);
        }
        
        .btn-send {
            border-radius: 12px;
            padding: 1rem 1.5rem;
            font-weight: 600;
            background: linear-gradient(135deg, var(--primary) 0%, #3a56c6 100%);
            border: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(78, 115, 223, 0.3);
        }
        
        .btn-send i {
            margin-right: 0.5rem;
        }
        
        @media (max-width: 768px) {
            .dispute-title {
                font-size: 1.25rem;
            }
            
            .dispute-icon {
                width: 40px;
                height: 40px;
                font-size: 1.25rem;
            }
            
            .card-body, .reply-form {
                padding: 1.5rem;
            }
            
            .message-bubble {
                max-width: 85%;
            }
            
            .dispute-info {
                flex-direction: column;
                gap: 1rem;
            }
        }
        
        .empty-messages {
            text-align: center;
            padding: 2rem;
            color: var(--gray-600);
        }
        
        .empty-messages i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: var(--gray-300);
        }
    </style>
</head>
<body>
    <div class="container my-5 dispute-container">
        <a href="javascript:history.back()" class="btn btn-secondary d-flex align-items-center fw-bold py-2 px-3 rounded-pill shadow-sm">
    <i class="bi bi-arrow-left me-2"></i>
    Retour
</a>
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card dispute-card">
                    {{-- En-tête du litige --}}
                    <div class="card-header card-header-danger">
                        <div class="d-flex justify-content-between align-items-center">
                            <h4 class="dispute-title text-white mb-0">
                                <div class="dispute-icon">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                Litige #{{ $dispute->id }} - Commande #{{ $dispute->order->id }}
                            </h4>
                            <span class="status-badge text-white">{{ ucfirst($dispute->status) }}</span>
                        </div>
        <button type="button" class="btn btn-danger d-flex align-items-center justify-content-center fw-bold py-2 px-3 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#reportDisputeModal">
    <i class="bi bi-flag-fill me-2"></i>
    Demander une intervention
</button>

                    <div class="card-body">
                        {{-- Détails du litige --}}
                        <div class="dispute-info">
                            <div class="info-item">
                                <i class="fas fa-flag"></i>
                                <span><strong>Raison :</strong> {{ $dispute->reasons }}</span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-user"></i>
                                <span><strong>Ouvert par :</strong> {{ $dispute->user->name }}</span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-calendar"></i>
                                <span><strong>Date :</strong> {{ $dispute->created_at->format('d/m/Y à H:i') }}</span>
                            </div>
                        </div>

                        <div class="divider"></div>

                        {{-- Section des messages --}}
                        <h5 class="mb-3 d-flex align-items-center">
                            <i class="fas fa-comments text-danger me-2"></i>
                            Conversation
                        </h5>
                        
                        <div class="messages-container">
                            @if($dispute->messages->count() > 0)
                                @foreach ($dispute->messages as $message)
                                    @if ($message->user_id === Auth::id())
                                        <div class="message message-user">
                                            <div class="message-bubble">
                                                <div class="message-sender">Vous</div>
                                                <div class="message-content">{{ $message->content }}</div>
                                                <div class="message-time">{{ $message->created_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                    @else
                                        <div class="message message-other">
                                            <div class="message-bubble">
                                                <div class="message-sender">{{ $message->user->name }}</div>
                                                <div class="message-content">{{ $message->content }}</div>
                                                <div class="message-time">{{ $message->created_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            @else
                                <div class="empty-messages">
                                    <i class="fas fa-comment-slash"></i>
                                    <p>Aucun message pour le moment</p>
                                </div>
                            @endif
                        </div>

                        <div class="divider"></div>

                        {{-- Formulaire pour répondre --}}
                        <form action="{{ route('disputes.reply', $dispute->id) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <div class="input-group">
                                    <textarea name="content" class="form-control" rows="3" placeholder="Écrivez votre réponse..." required></textarea>
                                    <button type="submit" class="btn btn-send text-white">
                                        <i class="fas fa-paper-plane"></i> Envoyer
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<div class="modal fade" id="reportDisputeModal" tabindex="-1" aria-labelledby="reportDisputeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow-lg border-0">
            <div class="modal-header bg-danger text-white border-0 rounded-top-4">
                <h5 class="modal-title fw-bold" id="reportDisputeModalLabel">
                    <i class="bi bi-flag-fill me-2"></i>
                    Signaler ce litige
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
        <div class="modal-body p-4">
    <p>Expliquez la raison pour laquelle vous demandez une intervention d'un administrateur.</p>
    
    {{-- Formulaire de signalement --}}
    <form action="{{ route('disputes.report', $dispute->id) }}" method="POST">
        @csrf
        
        <input type="hidden" name="user_id" value="{{ Auth::id() }}">
        <input type="hidden" name="dispute_id" value="{{ $dispute->id }}">

        <div class="mb-3">
            <label for="reason" class="form-label fw-bold">Raison du signalement</label>
            <select class="form-select" id="reason" name="reason" required>
                <option selected disabled value="">Choisir une raison...</option>
                <option value="Non-respect des conditions">Non-respect des conditions</option>
                <option value="Menaces ou insultes">Menaces ou insultes</option>
                <option value="Spam ou contenu inapproprié">Spam ou contenu inapproprié</option>
                <option value="Autre">Autre (préciser dans la description)</option>
            </select>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label fw-bold">Description (facultatif)</label>
            <textarea class="form-control" id="description" name="description" rows="4" placeholder="Fournissez plus de détails ici..."></textarea>
        </div>
        <div class="d-grid gap-2 mt-4">
            <button type="submit" class="btn btn-danger fw-bold py-2">
                Envoyer le signalement
            </button>
        </div>
    </form>
</div>
        </div>
    </div>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Faire défiler vers le bas pour voir les nouveaux messages
            const messagesContainer = document.querySelector('.messages-container');
            if (messagesContainer) {
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }
            
            // Focus automatique sur le textarea
            const textarea = document.querySelector('textarea[name="content"]');
            if (textarea) {
                textarea.focus();
            }
            
            // Animation pour les nouveaux messages
            const messages = document.querySelectorAll('.message');
            messages.forEach((message, index) => {
                message.style.animationDelay = `${index * 0.1}s`;
            });
        });
    </script>
</body>
</html>