@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Razredi</div>
    <div class="card-body">
        <h5 class="card-title"><strong>Naziv grupe: </strong>{{ $razredi->naziv_razreda }}</h5>
        <p class="card-text"><strong>Uzrast: </strong>{{ $razredi->uzrast }}</p>
        <p class="card-text"><strong>Voditelj grupe: </strong>{{ $razredi->zaposlenik ? $razredi->zaposlenik->ime : 'Nema voditelja' }}</p>
        <a href="{{ url('razredi') }}" class="btn btn-primary">Nazad na Grupe</a>

    </div>
</div>
@endsection
 