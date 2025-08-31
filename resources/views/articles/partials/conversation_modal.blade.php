<div class="modal fade" id="conversationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-3 shadow-lg">
            <div class="modal-header bg-primary text-white rounded-top-3">
                <h5 class="modal-title"><i class="bi bi-chat-dots me-2"></i> Conversation</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="conversationBody">
                <div class="text-center text-muted">Chargement des messages...</div>
            </div>
            <div class="modal-footer p-3">
    <form id="replyForm" class="d-flex w-100" action="{{ route('messages.store') }}" method="POST">
        @csrf
        <input type="hidden" id="replyConversationId" name="conversation_id">
        <textarea class="form-control me-2" name="content" rows="1" placeholder="Écrire un message..." required></textarea>
        <button type="submit" class="btn btn-primary">Envoyer</button>
    </form>
</div>
        </div>
    </div>
</div>