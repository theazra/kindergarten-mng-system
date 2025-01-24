@extends('layout')

@section('content')
<div class="card">
    <div class="card-header">
        <h2>Uplate</h2>
    </div>
    <div class="card-body">
        <a href="{{ route('uplate.create') }}" class="btn btn-success btn-sm" title="Dodaj novu uplatu">
            <i class="fa fa-plus" aria-hidden="true"></i> Dodaj novu uplatu
        </a>
        <br/><br/>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Broj računa</th>
                        <th>Polaznik</th>
                        <th>Razred</th>
                        <th>Iznos</th>
                        <th>Datum uplate</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($uplate as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->broj_racuna }}</td>
                        <td>{{ $item->polaznik->ime }} {{ $item->polaznik->prezime }}</td>
                        <td>{{ $item->polaznik->razred->naziv_razreda ?? 'Nepoznato' }}</td>
                        <td>{{ $item->iznos }}</td>
                        <td>{{ $item->datum_uplate }}</td>
                        <td>
                            <a href="{{ url('/uplate/' . $item->id) }}" class="btn btn-info btn-sm" title="Pregled uplate">
                                <i class="fa fa-eye" aria-hidden="true"></i> View
                            </a>

                            <form method="POST" action="{{ url('/uplate/' . $item->id) }}" accept-charset="UTF-8" style="display:inline">
                                @method('DELETE')
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm" title="Obriši uplatu" onclick="return confirm('Da li ste sigurni da želite obrisati ovu uplatu?')">
                                    <i class="fa fa-trash-o" aria-hidden="true"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
