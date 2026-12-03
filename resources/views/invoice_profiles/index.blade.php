@extends('layouts.app')
@section('content')
<div class="container py-4">
    @include('entreprises.header')
    <div class="d-flex justify-content-between align-items-center my-4">
        <div><h2>Profils vendeurs</h2><p>Gérez les entreprises qui peuvent apparaître comme vendeurs sur vos factures.</p></div>
        <a class="btn btn-primary" href="{{ route('invoice-profiles.create') }}">Ajouter un profil</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="table-responsive"><table class="table table-striped bg-white"><thead><tr><th>Entreprise</th><th>Nom commercial</th><th>NIF</th><th>État</th><th></th></tr></thead><tbody>
    @forelse($profiles as $profile)<tr><td>{{ $profile->name }} @if($profile->is_default)<span class="badge badge-primary">Par défaut</span>@endif</td><td>{{ $profile->trade_name ?: '—' }}</td><td>{{ $profile->tin ?: '—' }}</td><td>{{ $profile->is_active ? 'Actif' : 'Inactif' }}</td><td class="text-right"><a class="btn btn-sm btn-outline-secondary" href="{{ route('invoice-profiles.show', $profile) }}">Détails</a> <a class="btn btn-sm btn-outline-primary" href="{{ route('invoice-profiles.edit', $profile) }}">Modifier</a> @if(!$profile->is_default && $profile->is_active)<form class="d-inline" method="POST" action="{{ route('invoice-profiles.default', $profile) }}">@csrf<button class="btn btn-sm btn-outline-success">Par défaut</button></form>@endif <form class="d-inline" method="POST" action="{{ route('invoice-profiles.destroy', $profile) }}" onsubmit="return confirm('Supprimer ce profil vendeur ?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Supprimer</button></form></td></tr>@empty<tr><td colspan="5" class="text-center">Aucun profil enregistré.</td></tr>@endforelse
    </tbody></table></div>
</div>
@endsection
