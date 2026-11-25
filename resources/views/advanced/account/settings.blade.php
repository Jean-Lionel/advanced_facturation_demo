@extends('layouts.advanced')

@section('title', 'Paramètres du compte - Advanced IT')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="mb-4">
                <h1 class="h3 mb-1">Paramètres du compte</h1>
                <p class="text-muted mb-0">Gérez la sécurité de votre compte Advanced.</p>
            </div>

            <div class="card shadow-sm border-0" id="password">
                <div class="card-header bg-white py-3">
                    <h2 class="h5 mb-0"><i class="fas fa-lock me-2 text-primary"></i>Changer le mot de passe</h2>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('advanced.account.password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Mot de passe actuel</label>
                            <input id="current_password" name="current_password" type="password" class="form-control @error('current_password') is-invalid @enderror" required autocomplete="current-password">
                            @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Nouveau mot de passe</label>
                            <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" required minlength="8" autocomplete="new-password">
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">Utilisez au moins 8 caractères.</div>
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Confirmer le nouveau mot de passe</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" required minlength="8" autocomplete="new-password">
                        </div>

                        <button type="submit" class="btn btn-primary"><i class="fas fa-key me-1"></i>Mettre à jour le mot de passe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
