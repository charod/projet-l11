<!-- resources/views/auth/login.blade.php -->

@extends('layouts.app2') {{-- ou layouts.master selon ton projet --}}

@section('content')
<div class="container">
    <h2>Connexion</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label>Email :</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="form-control">
            @error('email')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Mot de passe :</label>
            <input type="password" name="password" required class="form-control">
            @error('password')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Connexion</button>
    </form>
</div>
@endsection
