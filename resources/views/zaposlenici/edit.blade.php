@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Uredi</div>
    <div class="card-body">

        <form action="{{ url('zaposlenici/' . $zaposlenici->id) }}" method="post">
            {!! csrf_field() !!}
            @method("PATCH")
            <input type="hidden" name="id" value="{{ $zaposlenici->id }}" />
            <label>Ime</label></br>
            <input type="text" name="ime" id="ime" value="{{ $zaposlenici->ime }}" class="form-control" /></br>
            <label>Prezime</label></br>
            <input type="text" name="prezime" id="prezime" value="{{ $zaposlenici->prezime }}" class="form-control" /></br>
            <label>Godište</label></br>
            <input type="text" name="godiste" id="godiste" value="{{ $zaposlenici->godiste }}" class="form-control" /></br>
            <label>Adresa</label></br>
            <input type="text" name="adresa" id="adresa" value="{{ $zaposlenici->adresa }}" class="form-control" /></br>
            <input type="submit" value="Update" class="btn btn-success" /></br>
        </form>
        
    </div>
</div>
@stop