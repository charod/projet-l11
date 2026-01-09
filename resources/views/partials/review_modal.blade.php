{{-- resources/views/partials/review_modal.blade.php --}}
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('avis.store') }}" method="POST">
                @csrf
                <input type="hidden" name="article_id" value="{{ $article->id }}">

                {{-- user_id : on prend le bon selon si vendeur ou acheteur --}}
                <input type="hidden" name="user_id" value="{{ $isSeller ? $order->user_id : $article->user_id }}">

                {{-- transaction_id seulement si existe --}}
                @if(isset($transactionId) && $transactionId)
                    <input type="hidden" name="transaction_id" value="{{ $transactionId }}">
                @endif

                <div class="modal-header">
                    <h5 class="modal-title">
                        Noter votre transaction avec 
                        <strong>
                            {{ $isSeller ? $order->user->name : $article->user->name }}
                        </strong>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    <p class="mb-4">Comment évaluez-vous votre expérience ?</p>

                    <div class="mb-4">
                        <div id="note-stars" class="d-inline-flex gap-2 fs-3">
                            @for($i = 5; $i >= 1; $i--)
                                <i class="bi bi-star-fill text-muted review-star" data-rating="{{ $i }}" style="cursor:pointer;"></i>
                            @endfor
                            <input type="hidden" name="note" id="review-note" required>
                        </div>
                    </div>

                    <textarea name="comment" class="form-control" rows="3" placeholder="Votre commentaire (facultatif)"></textarea>
                </div>

                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary" disabled id="submitReviewBtn">
                        Envoyer l'avis
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const stars = document.querySelectorAll('#note-stars .review-star');
        const input = document.getElementById('review-note');
        const btn = document.getElementById('submitReviewBtn');

        stars.forEach(star => {
            star.addEventListener('click', function () {
                const rating = this.dataset.rating;
                input.value = rating;
                btn.disabled = false;

                stars.forEach(s => {
                    s.classList.toggle('text-warning', s.dataset.rating <= rating);
                    s.classList.toggle('text-muted', s.dataset.rating > rating);
                });
            });
        });
    });
</script>