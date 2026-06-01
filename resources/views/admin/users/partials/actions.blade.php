<div class="d-flex justify-content-center gap-2">
    <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-outline-info" title="Voir">
        <i class="bi bi-eye"></i>
    </a>

    @if($user->restricted_until && now()->lessThan($user->restricted_until))
        <button type="button" class="btn btn-sm btn-success unrestrict-trigger" data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}">
            <i class="bi bi-unlock-fill"></i>
        </button>
    @else
        <button type="button" class="btn btn-sm btn-warning restrict-trigger" data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}">
            <i class="bi bi-lock-fill"></i>
        </button>
    @endif

    @if(!$user->is_banned)
        <button type="button" class="btn btn-sm btn-danger ban-trigger" data-user-id="{{ $user->id }}" data-user-name="{{ $user->name }}">
            <i class="bi bi-slash-circle-fill"></i>
        </button>
    @else
        <form action="{{ route('admin.users.unban', $user->id) }}" method="POST" class="d-inline">
            @csrf @method('PUT')
            <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-person-check-fill"></i></button>
        </form>
    @endif
</div>