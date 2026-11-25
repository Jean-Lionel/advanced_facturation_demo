@extends('layouts.advanced')

@section('title', 'Ajouter un utilisateur - Advanced IT')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <a href="{{ route('advanced.users.index') }}" class="small text-decoration-none"><i class="fas fa-arrow-left me-1"></i>Utilisateurs Advanced</a>
                <h1 class="h3 mt-2 mb-1">Ajouter un utilisateur</h1>
                <p class="text-muted mb-0">Créez un compte, choisissez son rôle et accordez-lui l’accès à Advanced.</p>
            </div>
            @include('advanced.users._form', ['user' => $user, 'roles' => $roles, 'isEditing' => false])
        </div>
    </div>
</div>
@endsection
