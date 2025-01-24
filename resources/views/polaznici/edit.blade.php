@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Uredi</div>
    <div class="card-body">

        <form action="{{ url('polaznici/' . $polaznik->id) }}" method="post">  <!-- Promenjeno iz $polaznici u $polaznik -->
            {!! csrf_field() !!}
            @method("PATCH")
            <input type="hidden" name="id" value="{{ $polaznik->id }}" />  <!-- Promenjeno iz $polaznici u $polaznik -->
            <label>Ime</label></br>
            <input type="text" name="ime" id="ime" value="{{ $polaznik->ime }}" class="form-control" /></br>  <!-- Promenjeno iz $polaznici u $polaznik -->
            <label>Prezime</label></br>
            <input type="text" name="prezime" id="prezime" value="{{ $polaznik->prezime }}" class="form-control" /></br>  <!-- Promenjeno iz $polaznici u $polaznik -->
            <label>Godište</label></br>
            <input type="text" name="godiste" id="godiste" value="{{ $polaznik->godiste }}" class="form-control" /></br>  <!-- Promenjeno iz $polaznici u $polaznik -->
            <label>Adresa</label></br>
            <input type="text" name="adresa" id="adresa" value="{{ $polaznik->adresa }}" class="form-control" /></br>  <!-- Promenjeno iz $polaznici u $polaznik -->
            <label>Grupa</label></br>
            <select name="id_razred" id="id_razred" class="form-control">
                @foreach($razredi as $id => $naziv)
                    <option value="{{ $id }}" {{ $polaznik->id_razred == $id ? 'selected' : '' }}>{{ $naziv }}</option>  <!-- Promenjeno iz $polaznici u $polaznik -->
                @endforeach
            </select>
            
            </br>
            <input type="submit" value="Update" class="btn btn-success" /></br>
        </form>
        
    </div>
</div>
@stop
