@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <h1>Vérification d'identité (KYC)</h1>
    <hr>

    {{-- Messages de succès ou d'erreur --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Statut de la vérification --}}
    @if ($kycVerification)
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Statut de votre vérification</h5>
                <p>Statut actuel :
                    @if ($kycVerification->status === 'pending')
                        <span class="badge bg-warning text-dark">En attente</span>
                    @elseif ($kycVerification->status === 'in_review')
                        <span class="badge bg-info text-dark">En cours de vérification</span>
                    @elseif ($kycVerification->status === 'verified')
                        <span class="badge bg-success">Vérifié</span>
                    @elseif ($kycVerification->status === 'rejected')
                        <span class="badge bg-danger">Rejeté</span>
                    @endif
                </p>

                @if ($kycVerification->status === 'rejected' && $kycVerification->rejection_reason)
                    <div class="alert alert-danger mt-3">
                        <p class="mb-0"><strong>Raison du rejet :</strong> {{ $kycVerification->rejection_reason }}</p>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- Formulaire de soumission manuelle de documents --}}
    @if (!$kycVerification || $kycVerification->status === 'rejected')
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title">Soumettre vos documents manuellement</h5>
                <form action="{{ route('kyc.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label for="document_type" class="form-label">Type de document</label>
                        <select class="form-select @error('document_type') is-invalid @enderror" id="document_type" name="document_type">
                            <option value="cni" selected>Carte Nationale d'Identité (CNI)</option>
                            <option value="passport">Passeport</option>
                        </select>
                        @error('document_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="document_front" class="form-label">Recto du document</label>
                        <input class="form-control @error('document_front') is-invalid @enderror" type="file" id="document_front" name="document_front" required>
                        @error('document_front')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3" id="document_back_div">
                        <label for="document_back" class="form-label">Verso du document (si applicable)</label>
                        <input class="form-control @error('document_back') is-invalid @enderror" type="file" id="document_back" name="document_back">
                        @error('document_back')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="selfie_with_document" class="form-label">Selfie avec votre document</label>
                        <input class="form-control @error('selfie_with_document') is-invalid @enderror" type="file" id="selfie_with_document" name="selfie_with_document">
                        @error('selfie_with_document')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Soumettre les documents</button>
                </form>
            </div>
        </div>
    @endif

    {{-- Boutons Didit pour démarrer la vérification --}}
    @if (!$kycVerification || in_array($kycVerification->status, ['pending', 'rejected']))
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Commencer la vérification Didit</h5>
                <p class="text-muted">Cliquez sur le workflow souhaité pour lancer la vérification Didit.</p>

                <a href="{{ route('kyc.start', ['type' => 'custom']) }}" class="btn btn-primary mb-2">KYC Standard</a>
                <a href="{{ route('kyc.start', ['type' => 'age']) }}" class="btn btn-secondary mb-2">Vérification de l'âge</a>
                <a href="{{ route('kyc.start', ['type' => 'biometric']) }}" class="btn btn-success mb-2">Authentification biométrique</a>
            </div>
        </div>
    @else
        <div class="alert alert-info">
            Votre vérification est déjà en cours ou terminée. Vous n’avez pas besoin de relancer les workflows.
        </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const documentType = document.getElementById('document_type');
    const documentBackDiv = document.getElementById('document_back_div');

    function toggleDocumentBack() {
        if (documentType.value === 'passport') {
            documentBackDiv.style.display = 'none';
        } else {
            documentBackDiv.style.display = 'block';
        }
    }

    documentType.addEventListener('change', toggleDocumentBack);
    toggleDocumentBack(); // initial check
});
</script>
@endpush
