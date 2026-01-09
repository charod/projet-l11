{{-- resources/views/shippings/schedule_handover.blade.php --}}

@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4>Planification du Rendez-vous de Remise</h4>
        </div>
        
        <div class="card-body">
            
            {{-- 1. Affichage des messages Flash (succès/erreur) --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <p>Veuillez proposer une date et heure pour la remise en main propre de l'article **{{ $article->name }}**.</p>
            
            {{-- Détails de l'adresse de rencontre (extraite de l'objet Shipping) --}}
            <div class="alert alert-info small p-2 mb-4">
                <i class="bi bi-geo-alt-fill me-1"></i> 
                Lieu de Remise (Basé sur l'adresse de l'acheteur) : 
                <strong>{{ $shipping->shipping_address }}, {{ $shipping->shipping_postal_code }} {{ $shipping->shipping_city }}</strong>
            </div>

            <form method="POST" action="{{ route('shipping.schedule.store', $shipping->id) }}">
                @csrf
                
                <div class="mb-3">
                    <label for="appointment_date" class="form-label">Date du rendez-vous</label>
                    <input type="date" 
                           name="appointment_date" 
                           id="appointment_date" 
                           class="form-control @error('appointment_date') is-invalid @enderror" 
                           required 
                           min="{{ now()->format('Y-m-d') }}"
                           value="{{ old('appointment_date') }}">
                    
                    {{-- 2. Affichage des erreurs de validation --}}
                    @error('appointment_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="appointment_time" class="form-label">Heure du rendez-vous</label>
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

                <button type="submit" class="btn btn-success mt-3">
                    <i class="bi bi-send me-2"></i> Proposer le Créneau à l'acheteur
                </button>
                <a href="{{ route('user.sold.items') }}" class="btn btn-secondary mt-3 ms-2">Annuler</a>
            </form>
        </div>
    </div>
</div>
@endsection