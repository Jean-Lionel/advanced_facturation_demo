@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>{{ $profile->exists ? 'Modifier le profil vendeur' : 'Ajouter un profil vendeur' }}</h2>
<form method="POST" enctype="multipart/form-data" action="{{ $profile->exists ? route('invoice-profiles.update', $profile) : route('invoice-profiles.store') }}" class="card card-body">
@csrf @if($profile->exists) @method('PUT') @endif
<div class="row">
@foreach(['name'=>'Nom de l’entreprise','trade_name'=>'Nom commercial','tin'=>'NIF','rc'=>'Registre de commerce (RC)','phone'=>'Téléphone','email'=>'Email','website'=>'Site web','country'=>'Pays','city'=>'Ville','currency'=>'Devise par défaut','bank_name'=>'Banque','bank_account'=>'Numéro de compte','iban'=>'IBAN'] as $field=>$label)
<div class="col-md-4 form-group"><label>{{ $label }} @if(in_array($field,['name','country','currency'])) * @endif</label><input class="form-control" name="{{ $field }}" value="{{ old($field, $profile->$field) }}" @if(in_array($field,['name','country','currency'])) required @endif>@error($field)<small class="text-danger">{{ $message }}</small>@enderror</div>
@endforeach
<div class="col-md-6 form-group"><label>Adresse</label><textarea class="form-control" name="address">{{ old('address',$profile->address) }}</textarea></div>
<div class="col-md-6 form-group"><label>Pied de page</label><textarea class="form-control" name="footer">{{ old('footer',$profile->footer) }}</textarea></div>
<div class="col-md-6 form-group"><label>Logo</label><input type="file" class="form-control-file" name="logo" accept="image/*">@if($profile->logo)<img src="{{ asset('storage/'.$profile->logo) }}" style="max-height:70px" class="mt-2">@endif</div>
<div class="col-md-3 form-group"><label><input type="checkbox" name="is_active" value="1" {{ !$profile->exists || $profile->is_active ? 'checked' : '' }}> Profil actif</label></div>
<div class="col-md-3 form-group"><label><input type="checkbox" name="is_default" value="1" {{ $profile->is_default ? 'checked' : '' }}> Profil par défaut</label></div>
</div><div><button class="btn btn-primary">Enregistrer</button> <a class="btn btn-light" href="{{ route('invoice-profiles.index') }}">Annuler</a></div></form></div>
@endsection
