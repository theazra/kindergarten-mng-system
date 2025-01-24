@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Upis</div>
    <div class="card-body">

        <div class="card-body">
            <h5 class="card-title"><strong>Naziv aktivnosti: </strong>{{ $upis->course->naziv_grupe }}</h5>
            <p class="card-text"><strong>ID polaznika : </strong>{{ $upis->polaznik->ime }} {{ $upis->polaznik->prezime }}</p>
            <p class="card-text"><strong>Datum polaska : </strong>{{ $upis->datum_polaska }}</p>
            <a href="{{ url('upis') }}" class="btn btn-primary">Nazad na Upis</a>

        </div>

    </hr>
    </div>
</div>
@endsection