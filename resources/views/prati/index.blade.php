@extends('layout')

@section('content')
<div class="container my-5">
    <h2 class="text-center mb-4">Evidencija Polaznika po Grupama</h2>
    <div class="card shadow-sm">

        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>Grupa</th>
                        <th>Broj Polaznika</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($razredi as $razred)
                        <tr>
                            <td>{{ $razred->naziv_razreda }}</td>
                            <td>{{ $razred->polaznici_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
