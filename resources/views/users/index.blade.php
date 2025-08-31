@extends('layouts.app')
@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Liste des utilisateurs</h1>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Nom d'utilisateur</th>
                    <th>Téléphone</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->phone ?? 'Non renseigné' }}</td>
                   <td>
                    
                <!-- Bouton Ajouterr-->
                <a href="{{route('register')}}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-circle-fill"></i>
                </a>
                <!-- Bouton Modifier -->
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-edit"></i> 
                </a>

                <!-- Formulaire de suppression -->
                <form action="{{ route('users.delete', $user->id) }}" method="POST" id="delete-form-{{ $user->id }}" style="display: inline-block;">
    @csrf
    @method('DELETE')
    <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $user->id }})">
        <i class="fas fa-trash"></i> 
    </button>
</form>

<script>
function confirmDelete(userId) {
    Swal.fire({
        title: 'Êtes-vous sûr ?',
        text: "Vous ne pourrez pas annuler cette action !",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Oui, supprimer !',
        cancelButtonText: 'Annuler'
    }).then((result) => {
        if (result.isConfirmed) {
            // Soumettre le formulaire correspondant à l'utilisateur
            document.getElementById('delete-form-' + userId).submit();
        }
    });
}
</script>

            </td>
        </tr>
        @endforeach
            </tbody>
        </table>
        <div class="d-flex justify-content-center mt-4"> 
    {{ $users->links() }}
</div>
    </div>
</body>
</html>
@endsection