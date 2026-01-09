{{-- resources/views/shippings/schedule_handover.blade.php --}}

@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white p-3">
                    <h4 class="mb-0"><i class="bi bi-calendar-plus me-2"></i> Planification du Rendez-vous de Remise</h4>
                </div>
                
                <div class="card-body p-4">
                    
                    {{-- 1. Affichage des messages Flash (succès/erreur) --}}
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <p class="lead">
                        Veuillez proposer une date et heure pour la remise en main propre de l'article **{{ $article->name }}** (#{{ $article->id }}).
                    </p>
                    
                    {{-- 2. Rappel du Lieu de Remise --}}
                    <div class="alert alert-info small p-3 mb-4">
                        <h6 class="text-info"><i class="bi bi-geo-alt-fill me-1"></i> Lieu de Remise (Adresse de l'Acheteur)</h6>
                        <address class="mb-0">
                            {{ $shipping->shipping_address ?? 'Non spécifié' }}<br>
                            {{ $shipping->shipping_postal_code ?? 'N/A' }} {{ $shipping->shipping_city ?? 'N/A' }}<br>
                            {{ $shipping->shipping_country ?? 'N/A' }}
                        </address>
                        <hr class="my-2">
                        <small class="text-muted">Il s'agit de l'adresse renseignée par l'acheteur lors de la commande.</small>
                    </div>

                    {{-- 3. Formulaire de Soumission --}}
                    <form method="POST" id="schedule-form" action="{{ route('shipping.schedule.store', $shipping->id) }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="appointment_date" class="form-label">Date du rendez-vous <span class="text-danger">*</span></label>
                                <input type="date" 
                                       name="appointment_date" 
                                       id="appointment_date" 
                                       class="form-control @error('appointment_date') is-invalid @enderror" 
                                       required 
                                       {{-- Limite la sélection à aujourd'hui ou après --}}
                                       min="{{ now()->format('Y-m-d') }}"
                                       value="{{ old('appointment_date') }}">
                                
                                @error('appointment_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="appointment_time" class="form-label">Heure du rendez-vous <span class="text-danger">*</span></label>
                                <input type="time" 
                                       name="appointment_time" 
                                       id="appointment_time" 
                                       class="form-control @error('appointment_time') is-invalid @enderror" 
                                       required
                                       value="{{ old('appointment_time') }}">

                                @error('appointment_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('user.sold.items') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i> Annuler et revenir
                            </a>
                            <button type="submit" id="submit-button" class="btn btn-success">
                                <i class="bi bi-send me-2"></i> Proposer le Créneau à l'acheteur
                            </button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('schedule-form');
        const submitButton = document.getElementById('submit-button');
        
        if (form && submitButton) {
            form.addEventListener('submit', function() {
                // Désactiver le bouton et changer le texte pour éviter les doubles soumissions
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Envoi en cours...';
            });
        }

        // Optionnel : S'assurer que la date minimum est respectée même si le navigateur la gère
        const dateInput = document.getElementById('appointment_date');
        const today = new Date().toISOString().split('T')[0];
        if (dateInput) {
            dateInput.setAttribute('min', today);
        }
    });
</script>
@endsection