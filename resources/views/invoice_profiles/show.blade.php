@extends('layouts.app')
@section('content')
<div class="container py-4"><h2>{{ $profile->name }} <small class="text-muted">{{ $profile->tin }}</small></h2><div class="card card-body"><dl class="row">
@foreach(['trade_name'=>'Nom commercial','rc'=>'RC','address'=>'Adresse','phone'=>'Téléphone','email'=>'Email','website'=>'Site web','country'=>'Pays','city'=>'Ville','currency'=>'Devise','bank_name'=>'Banque','bank_account'=>'Compte','iban'=>'IBAN','footer'=>'Pied de page'] as $field=>$label)<dt class="col-sm-3">{{ $label }}</dt><dd class="col-sm-9">{{ $profile->$field ?: '—' }}</dd>@endforeach
</dl><a class="btn btn-primary" href="{{ route('invoice-profiles.edit',$profile) }}">Modifier</a> <a class="btn btn-light" href="{{ route('invoice-profiles.index') }}">Retour</a></div></div>
@endsection
