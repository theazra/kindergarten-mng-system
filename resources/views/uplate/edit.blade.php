@extends('layout')

@section('content')
<div class="card">
    <div class="card-header">Izmeni uplatu</div>
    <div class="card-body">
        <form action="{{ route('uplate.update', $uplata->id) }}" method="post">
            @csrf
            @method('PUT') <!-- Koristi PUT metodu za ažuriranje -->

            <label for="id_polaznika">Polaznik:</label><br>
            <select name="id_polaznika" class="form-control">
                <option value="">Odaberite polaznika</option>
                @foreach($polaznici as $polaznik)
                    <option value="{{ $polaznik->id }}" 
                        {{ $uplata->polaznik->id == $polaznik->id ? 'selected' : '' }}>
                        {{ $polaznik->ime }} {{ $polaznik->prezime }}
                    </option>
                @endforeach
            </select><br>

            <label for="naziv_razreda">Razred:</label><br>
            <input type="text" id="naziv_razreda" class="form-control" value="{{ $uplata->polaznik->razred->naziv_razreda ?? 'Nepoznato' }}" readonly><br>

            <label for="broj_racuna">Broj računa:</label><br>
            <input type="text" name="broj_racuna" value="{{ $uplata->broj_racuna }}" class="form-control"><br>

            <label for="iznos">Iznos:</label><br>
            <input type="text" name="iznos" value="{{ $uplata->iznos }}" class="form-control"><br>

            <label for="datum_uplate">Datum uplate:</label><br>
            <input type="date" name="datum_uplate" value="{{ $uplata->datum_uplate }}" class="form-control"><br>

            <input type="submit" value="Spremi" class="btn btn-success">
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
