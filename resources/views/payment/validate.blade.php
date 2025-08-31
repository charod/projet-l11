<!-- resources/views/payment/validate.blade.php -->
@extends('layouts.app2')

@section('content')
<div class="container py-4">
    <div class="card">
        <div class="card-header">
            <h4>Valider une transaction</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('payment.validate') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="code" class="form-label">Code de validation</label>
                    <input type="text" class="form-control form-control-lg text-center" 
                           id="code" name="code" required maxlength="8"
                           placeholder="Entrez le code à 8 caractères">
                </div>
                
                <button type="submit" class="btn btn-primary w-100 py-3">
                    Valider le paiement
                </button>
            </form>
        </div>
    </div>
</div>
@endsection