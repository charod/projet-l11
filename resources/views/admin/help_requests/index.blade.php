@extends('layouts.app2')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Requêtes d'Aide</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Sujet</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($requests as $request)
                        <tr>
                            <td>{{ $request->id }}</td>
                            <td>{{ $request->subject }}</td>
                            <td>
                                <span class="badge {{ $request->status === 'pending' ? 'bg-warning' : ($request->status === 'closed' ? 'bg-success' : 'bg-info') }} text-white">{{ $request->status }}</span>
                            </td>
                            <td>{{ $request->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('admin.help_requests.show', $request->id) }}" class="btn btn-primary btn-sm">Voir et Répondre</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection