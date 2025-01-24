@extends('layout')
@section('content')

<div class="card">
    <div class="card-header">Unos novog zaposlenika</div>
    <div class="card-body">
        <form action="{{ url('zaposlenici') }}" method="post">
            {!! csrf_field() !!}
            <label>Ime</label></br>
            <input type="text" name="ime" id="ime" class="form-control"></br>
            <label>Prezime</label></br>
            <input type="text" name="prezime" id="prezime" class="form-control"></br>
            <label>Godište</label></br>
            <input type="text" name="godiste" id="godiste" class="form-control"></br>
            <label>Adresa</label></br>
            <input type="text" name="adresa" id="adresa" class="form-control"></br>
            <input type="submit" value="Dodaj" class="btn btn-success"></br>
        </form>
    </div>
</div>

@stop