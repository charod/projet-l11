<div class="success-v2-card">
    <div class="success-v2-card-head d-flex justify-content-between align-items-center">
        <h3 class="success-v2-card-title mb-0">Suivi de la transaction</h3>
        <span class="badge bg-indigo-light text-indigo rounded-pill px-3">Étapes</span>
    </div>

    <div class="success-v2-timeline">
        @foreach($tracking['steps'] as $step)
            <div class="success-v2-step {{ $step['state'] === 'done' ? 'is-done' : '' }} {{ $step['state'] === 'current' ? 'is-current' : '' }}">
                <div class="success-v2-step-dot">
                    <i class="bi {{ $step['icon'] }}"></i>
                </div>
                <div class="success-v2-step-body">
                    <p class="success-v2-step-title mb-1">{{ $step['title'] }}</p>
                    <p class="success-v2-step-text mb-0">{{ $step['text'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>