@extends('layout')

@section('content')
<div class="card">
    <div class="card-header">Dodaj novu uplatu</div>
    <div class="card-body">
        <form action="{{ route('uplate.store') }}" method="post">
            @csrf

            <label for="id_polaznika">Polaznik:</label><br>
            <select name="id_polaznika" class="form-control">
                <option value="">Odaberite polaznika</option>
                @foreach($polaznici as $polaznik)
                    <option value="{{ $polaznik->id }}">{{ $polaznik->ime }} {{ $polaznik->prezime }}</option>
                @endforeach
            </select>
            @error('id_polaznika')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <br>

            <label for="naziv_razreda">Razred:</label><br>
            <input type="text" id="naziv_razreda" class="form-control" readonly><br>

            <label for="broj_racuna">Broj računa:</label><br>
            <input type="text" name="broj_racuna" class="form-control">
            @error('broj_racuna')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <br>

            <label for="iznos">Iznos:</label><br>
            <input type="text" name="iznos" class="form-control">
            @error('iznos')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <br>

            <label for="datum_uplate">Datum uplate:</label><br>
            <input type="date" name="datum_uplate" class="form-control">
            @error('datum_uplate')
                <span class="text-danger">{{ $message }}</span>
            @enderror
            <br>

            <input type="submit" value="Dodaj" class="btn btn-success">
        </form>
    </div>
</div>

<script>
    const polaznikSelect = document.querySelector('select[name="id_polaznika"]');
    const razredInput = document.getElementById('naziv_razreda');

    const polazniciRazredi = @json($polaznici->mapWithKeys(function($polaznik) {
        return [$polaznik->id => $polaznik->razred->naziv_razreda ?? 'Nepoznato'];
    }));

    polaznikSelect.addEventListener('change', function() {
        const selectedPolaznikId = this.value;
        razredInput.value = polazniciRazredi[selectedPolaznikId] || 'Nepoznato';
    });
</script>
@endsection
