@extends('layouts.advanced')

@section('title', 'Modifier un utilisateur - Advanced IT')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <a href="{{ route('advanced.users.index') }}" class="small text-decoration-none"><i class="fas fa-arrow-left me-1"></i>Utilisateurs Advanced</a>
                <h1 class="h3 mt-2 mb-1">Modifier un utilisateur</h1>
                <p class="text-muted mb-0">Mettez à jour le compte, son rôle et son droit d’accès à Advanced.</p>
            </div>
            @include('advanced.users._form', ['user' => $user, 'roles' => $roles, 'isEditing' => true])
        </div>
    </div>
</div>
@endsection
