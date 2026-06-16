@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Zaposlenik</div>
    <div class="card-body">

        <div class="card-body">
            <h5 class="card-title"><strong>Ime : </strong>{{ $zaposlenici->ime }}</h5>
            <p class="card-text"><strong>Prezime : </strong>{{ $zaposlenici->prezime }}</p>
            <p class="card-text"><strong>Godište : </strong>{{ $zaposlenici->godiste }}</p>
            <p class="card-text"><strong>Adresa : </strong>{{ $zaposlenici->adresa }}</p>
            <a href="{{ url('zaposlenici') }}" class="btn btn-primary">Nazad na Zaposlenike</a>
        </div>

    </hr>
    </div>
</div>
@endsection