@extends('layouts.app2')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                <i class="bi bi-envelope-check fs-1 text-primary mb-3"></i>
                <h2 class="fw-bold">Vérifiez votre adresse email</h2>
                <p class="text-muted fs-5">
                    Avant de continuer, merci de cliquer sur le lien de confirmation que nous venons de vous envoyer par email.
                </p>
                <div class="alert alert-info mt-3">
                    Si vous n'avez pas reçu l'email, vérifiez vos spams.
                </div>
                
                <form method="POST" action="{{ route('verification.resend') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        Renvoyer l'email de confirmation
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection