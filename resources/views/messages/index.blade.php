@extends('layouts.app')

@section('content')
    <h1>Mes conversations</h1>

    @foreach ($conversations as $userId => $messages)
        @php
            $firstMessage = $messages->first();
            $otherUser = $firstMessage->sender_id === auth()->id() ? $firstMessage->recipient : $firstMessage->sender;
        @endphp

        <div class="conversation">
            <h3>Avec {{ $otherUser->name }}</h3>
            <p>Dernier message : {{ $firstMessage->content }}</p>
            <small>Envoyé le {{ $firstMessage->created_at->format('d/m/Y H:i') }}</small>
        </div>
        <hr>
    @endforeach
@endsection
