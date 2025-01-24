@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Polaznici</div>
    <div class="card-body">

        <div class="card-body">
            <h5 class="card-title"><strong>Ime : </strong>{{ $polaznik->ime }}</h5>
            <p class="card-text"><strong>Prezime : </strong>{{ $polaznik->prezime }}</p>
            <p class="card-text"><strong>Godište : </strong>{{ $polaznik->godiste }}</p>
            <p class="card-text"><strong>Adresa : </strong>{{ $polaznik->adresa }}</p>
            <p class="card-text"><strong>Grupa : </strong>{{ $polaznik->razred->naziv_razreda }}</p>
            <a href="{{ url('polaznici') }}" class="btn btn-primary">Nazad na Polaznike</a>

        </div>

    </hr>
    </div>
</div>
@endsection