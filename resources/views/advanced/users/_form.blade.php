<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ $isEditing ? route('advanced.users.update', $user) : route('advanced.users.store') }}">
            @csrf
            @if($isEditing) @method('PUT') @endif

            <div class="mb-3">
                <label for="name" class="form-label">Nom complet</label>
                <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required maxlength="255" autocomplete="email">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="role_id" class="form-label">Rôle d’accès</label>
                <select id="role_id" name="role_id" class="form-select @error('role_id') is-invalid @enderror" required>
                    <option value="">Choisir un rôle</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ (string) old('role_id', optional($user->roles->first())->id) === (string) $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
                @error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="form-check form-switch mb-4">
                @if((int) $user->id === 1)
                    <input type="hidden" name="can_access_advanced" value="1">
                    <input id="can_access_advanced" type="checkbox" class="form-check-input" checked disabled>
                    <label for="can_access_advanced" class="form-check-label fw-semibold">Accès permanent (administrateur principal)</label>
                    <div class="form-text">Ce compte conserve toujours l’accès pour gérer les autorisations Advanced.</div>
                @else
                    <input type="hidden" name="can_access_advanced" value="0">
                    <input id="can_access_advanced" name="can_access_advanced" value="1" type="checkbox" class="form-check-input @error('can_access_advanced') is-invalid @enderror" {{ (string) old('can_access_advanced', $user->can_access_advanced ? '1' : '0') === '1' ? 'checked' : '' }}>
                    <label for="can_access_advanced" class="form-check-label fw-semibold">Autoriser l’accès à Advanced</label>
                    <div class="form-text">Activez ce droit pour autoriser ce compte à utiliser l’espace Advanced.</div>
                @endif
                @error('can_access_advanced')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">{{ $isEditing ? 'Nouveau mot de passe (facultatif)' : 'Mot de passe initial' }}</label>
                <input id="password" name="password" type="password" class="form-control @error('password') is-invalid @enderror" @if(!$isEditing) required @endif minlength="8" autocomplete="new-password">
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Au moins 8 caractères. Laissez vide pour conserver le mot de passe actuel lors d’une modification.</div>
            </div>

            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" @if(!$isEditing) required @endif minlength="8" autocomplete="new-password">
            </div>

            @if(!$isEditing)
                <div class="alert alert-info small">Communiquez le mot de passe initial à l’utilisateur par un canal sécurisé.</div>
            @endif

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>{{ $isEditing ? 'Enregistrer les modifications' : 'Créer le compte' }}</button>
                <a href="{{ route('advanced.users.index') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
