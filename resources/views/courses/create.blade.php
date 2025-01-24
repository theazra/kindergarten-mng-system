@extends('layout')
@section('content')

<div class="card">
    <div class="card-header">Aktivnosti</div>
    <div class="card-body">
        <form action="{{ url('courses') }}" method="post">
            {!! csrf_field() !!}
            <label>Naziv aktivnosti</label></br>
            <input type="text" name="naziv_grupe" id="naziv_grupe" class="form-control"></br>
            <label>Uzrast</label></br>
            <input type="text" name="uzrast" id="uzrast" class="form-control"></br>
            <label>Voditelj aktivnosti</label></br>
            <select name="voditelj_grupe" id="voditelj_grupe" class="form-control">
                @foreach($zaposlenici as $id => $ime)
                    <option value="{{ $id }}">{{ $ime }}</option>
                @endforeach
            </select>
            </br>
            <input type="submit" value="Dodaj" class="btn btn-success"></br>
        </form>
    </div>
</div>

@stop