@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Uredi</div>
    <div class="card-body">

        <form action="{{ url('razredi/' . $razredi->id) }}" method="post">
            {!! csrf_field() !!}
            @method("PATCH")
            <input type="hidden" name="id" value="{{ $razredi->id }}" />
            <label>Naziv razreda</label></br>
            <input type="text" name="naziv_razreda" id="naziv_razreda" value="{{ $razredi->naziv_razreda }}" class="form-control" /></br>
            <label>Uzrast</label></br>
            <input type="text" name="uzrast" id="uzrast" value="{{ $razredi->uzrast }}" class="form-control" /></br>
            <label>Voditelj grupe</label></br>
            <select name="voditelj_grupe" id="voditelj_grupe" class="form-control">
                @foreach($zaposlenici as $id => $ime)
                    <option value="{{ $id }}" @if($razredi->voditelj_grupe == $id) selected @endif>{{ $ime }}</option>
                @endforeach
            </select></br> 
            <input type="submit" value="Update" class="btn btn-success" /></br>
        </form>
        
    </div>
</div>
@stop