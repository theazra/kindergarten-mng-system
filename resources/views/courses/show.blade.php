@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Aktivnosti</div>
    <div class="card-body">
        <h5 class="card-title"><strong>Naziv aktivnosti: </strong>{{ $course->naziv_grupe }}</h5>
        <p class="card-text"><strong>Uzrast: </strong>{{ $course->uzrast }}</p>
        <p class="card-text"><strong>Voditelj aktivnosti: </strong>{{ $course->zaposlenik ? $course->zaposlenik->ime : 'Nema voditelja' }}</p>
        <a href="{{ url('courses') }}" class="btn btn-primary">Nazad na Sport/aktivnosti</a>

    </div>
</div>
@endsection
