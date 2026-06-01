@extends('layouts.app2')

@section('content')
<div class="container">
    <h2>Vérification à deux facteurs</h2>
    <p>Entre ton code Google Authenticator ou un recovery code :</p>

    <form method="POST" action="{{ url('/two-factor-challenge') }}">
        @csrf
        <div class="mb-3">
            <label>Code</label>
            <input type="text" name="code" class="form-control" autofocus>
        </div>
        <div class="mb-3">
            <label>Code de récupération</label>
            <input type="text" name="recovery_code" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Vérifier</button>
    </form>
</div>
@endsection
