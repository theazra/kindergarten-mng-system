@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Uredi</div>
    <div class="card-body">

        <form action="{{ url('upis' . $upis->id) }}" method="post">
            {!! csrf_field() !!}
            @method("PATCH")
            <input type="hidden" name="id" value="{{ $upis->id }}" />
            <label>Naziv aktivnosti</label></br>
                <select name="id_grupe" id="id_grupe" class="form-control">
                    @foreach($courses as $id => $naziv)
                        <option value="{{ $id }}" {{ old('id_grupe') == $id ? 'selected' : '' }}>{{ $naziv }}</option>
                    @endforeach
                </select>
                </br>
            <label>ID polaznika</label></br>
            <input type="text" name="id_polaznika" id="id_polaznika" value="{{ $upis->id_polaznika }}" class="form-control" /></br>
            <label>Datum</label></br>
            <input type="text" name="datum_polaska" id="datum_polaska" value="{{ $upis->datum_polaska }}" class="form-control" /></br>
            <input type="submit" value="Update" class="btn btn-success" /></br>
        </form>
        
    </div>
</div>
@stop