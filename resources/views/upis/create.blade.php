@extends('layout')
@section('content')

<div class="card">
    <div class="card-header">Upis polaznika u sport/aktivnosti</div>
    <div class="card-body">
        <form action="{{ url('upis') }}" method="post">
            @csrf
            <label for="id_polaznika">Polaznik:</label>
            <select name="id_polaznika" id="id_polaznika" class="form-control">
                @foreach($polaznici as $id => $ime)
                    <option value="{{ $id }}">{{ $ime }}</option>
                @endforeach
            </select></br>
            
            <label for="id_grupe">Grupa:</label>
            <select name="id_grupe" id="id_grupe" class="form-control">
                @foreach($grupe as $id => $naziv)
                    <option value="{{ $id }}">{{ $naziv }}</option>
                @endforeach
            </select></br>
            
            <label for="datum_polaska">Datum polaska:</label>
            <input type="date" name="datum_polaska" id="datum_polaska" class="form-control"></br>
            
            <button type="submit" class="btn btn-success">Dodaj</button>
        </form>
        
    </div>
</div>

@stop