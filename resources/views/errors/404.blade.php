@extends('layouts.app2') {{-- Utilisez votre layout principal --}}

@section('content')
<div class="d-flex align-items-center justify-content-center vh-100">
    <div class="text-center">
        <h1 class="display-1 fw-bold">404</h1>
        <p class="fs-3"> <span class="text-danger">Oups!</span> Page non trouvée.</p>
        <p class="lead">
            La page que vous recherchez n'existe pas.
        </p>
        <a href="{{ url('/') }}" class="btn btn-primary">Retourner à l'accueil</a>
    </div>
</div>
@endsection