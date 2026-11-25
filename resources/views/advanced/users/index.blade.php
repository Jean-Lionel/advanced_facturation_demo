@extends('layouts.advanced')

@section('title', 'Utilisateurs Advanced - Advanced IT')

@section('content')
<div class="container-fluid py-4 px-lg-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Utilisateurs Advanced</h1>
            <p class="text-muted mb-0">Créez les comptes et attribuez leur rôle d’accès.</p>
        </div>
        <a href="{{ route('advanced.users.create') }}" class="btn btn-primary"><i class="fas fa-user-plus me-2"></i>Ajouter un utilisateur</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col" class="ps-4">Nom</th>
                        <th scope="col">Adresse e-mail</th>
                        <th scope="col">Rôle</th>
                        <th scope="col">Droit Advanced</th>
                        <th scope="col" class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $user->name }} @if($user->id === Auth::id())<span class="badge bg-light text-dark ms-1">Vous</span>@endif</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @forelse($user->roles as $role)
                                    <span class="badge bg-primary-subtle text-primary">{{ $role->name }}</span>
                                @empty
                                    <span class="text-muted">Aucun rôle</span>
                                @endforelse
                            </td>
                            <td>
                                @if($user->can_access_advanced || (int) $user->id === 1)
                                    <span class="badge text-bg-success">Autorisé</span>
                                @else
                                    <span class="badge text-bg-secondary">Refusé</span>
                                @endif
                            </td>
                            <td class="text-end pe-4"><a href="{{ route('advanced.users.edit', $user) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-pen me-1"></i>Modifier</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-5">Aucun utilisateur n’est enregistré.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="card-footer bg-white">{{ $users->links() }}</div>
        @endif
    </div>
</div>
@endsection
