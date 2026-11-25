@extends('layouts.advanced')

@section('title', 'Historique d’activité - Advanced IT')

@section('content')
<div class="container-fluid px-lg-4 py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Historique d’activité</h1>
            <p class="text-muted mb-0">Créations et modifications des transactions, membres, organisations, types, documents et comptes.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('advanced.activity-logs.index') }}" class="card card-body mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="user_id" class="form-label">Utilisateur</label>
                <select id="user_id" name="user_id" class="form-select">
                    <option value="">Tous les utilisateurs</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" @selected((string) request('user_id') === (string) $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="from" class="form-label">Du</label>
                <input id="from" name="from" type="date" class="form-control" value="{{ request('from') }}">
            </div>
            <div class="col-md-3">
                <label for="to" class="form-label">Au</label>
                <input id="to" name="to" type="date" class="form-control" value="{{ request('to') }}">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary flex-grow-1" type="submit"><i class="fas fa-filter me-1"></i>Filtrer</button>
                <a class="btn btn-outline-secondary" href="{{ route('advanced.activity-logs.index') }}" aria-label="Effacer les filtres"><i class="fas fa-times"></i></a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th scope="col">Date et heure</th>
                        <th scope="col">Utilisateur</th>
                        <th scope="col">Action</th>
                        <th scope="col">Requête</th>
                        <th scope="col">Résultat</th>
                        <th scope="col">Adresse IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="text-nowrap">{{ optional($log->created_at)->format('d/m/Y H:i:s') }}</td>
                            <td>{{ optional($log->user)->name ?? 'Compte supprimé' }}</td>
                            <td><code>{{ $log->action }}</code></td>
                            <td><span class="badge text-bg-light border">{{ $log->method }}</span> <span class="text-break">{{ $log->path }}</span></td>
                            <td><span class="badge {{ $log->status_code >= 400 ? 'text-bg-danger' : 'text-bg-success' }}">{{ $log->status_code ?? '—' }}</span></td>
                            <td class="text-muted">{{ $log->ip_address ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-5">Aucune activité enregistrée pour ces filtres.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($logs->hasPages())
            <div class="card-footer">{{ $logs->links() }}</div>
        @endif
    </div>
    <p class="small text-muted mt-3 mb-0">Seules les créations et modifications sont journalisées. Le contenu des formulaires et les mots de passe ne sont pas stockés.</p>
</div>
@endsection
