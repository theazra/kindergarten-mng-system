@extends('layout')

@section('content')
<div class="card">
    <div class="card-header">Detalji uplate</div>
    <div class="card-body">
        <h5><strong>Broj računa: </strong>{{ $uplata->broj_racuna }} </h5>
        <p><strong>Polaznik: </strong> {{ $uplata->polaznik->ime }} {{ $uplata->polaznik->prezime }}</p>
        <p><strong>Razred: </strong> {{ $uplata->polaznik->razred->naziv_razreda ?? 'Nepoznato' }}</p>
        <p><strong>Iznos: </strong> {{ $uplata->iznos }}</p>
        <p><strong>Datum uplate: </strong> {{ $uplata->datum_uplate }}</p>
        
        <a href="{{ url('uplate') }}" class="btn btn-primary">Nazad na uplate</a>
    </div>
</div>
@endsection
