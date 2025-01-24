@extends('layout')
@section('content')
<div class="card">
    <div class="card-header">Uredi</div>
    <div class="card-body">

        <form action="{{ url('courses/' . $courses->id) }}" method="post">
            {!! csrf_field() !!}
            @method("PATCH")
            <input type="hidden" name="id" value="{{ $courses->id }}" />
            <label>Naziv aktivnosti</label></br>
            <input type="text" name="naziv_grupe" id="naziv_grupe" value="{{ $courses->naziv_grupe }}" class="form-control" /></br>
            <label>Uzrast</label></br>
            <input type="text" name="uzrast" id="uzrast" value="{{ $courses->uzrast }}" class="form-control" /></br>
            <label>Voditelj aktivnosti</label></br>
            <select name="voditelj_grupe" id="voditelj_grupe" class="form-control">
                @foreach($zaposlenici as $id => $ime)
                    <option value="{{ $id }}" @if($courses->voditelj_grupe == $id) selected @endif>{{ $ime }}</option>
                @endforeach
            </select></br> 
            <input type="submit" value="Update" class="btn btn-success" /></br>
        </form>
        
    </div>
</div>
@stop