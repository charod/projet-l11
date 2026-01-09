@extends('layouts.app2')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Détails de la Requête</h1>
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Sujet : {{ $helpRequest->subject }}</h6>
        </div>
        <div class="card-body">
            <p><strong>De :</strong> {{ $helpRequest->email }}</p>
            <p><strong>Message :</strong></p>
            <p class="border p-3 bg-light rounded">{{ $helpRequest->message }}</p>

            @if ($helpRequest->admin_response)
                <h5 class="mt-4">Réponse de l'administrateur :</h5>
                <p class="border p-3 bg-light rounded">{{ $helpRequest->admin_response }}</p>
            @endif

            <hr>

            @if ($helpRequest->status !== 'closed')
                <h5 class="mt-4">Répondre à cette requête</h5>
                <form action="{{ route('admin.help_requests.respond', $helpRequest->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="response">Votre réponse :</label>
                        <textarea name="response" id="response" rows="5" class="form-control @error('response') is-invalid @enderror"></textarea>
                        @error('response')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-success">Envoyer la réponse</button>
                </form>
            @else
                <div class="alert alert-info">Cette requête a déjà été traitée.</div>
            @endif
        </div>
    </div>
</div>
@endsection