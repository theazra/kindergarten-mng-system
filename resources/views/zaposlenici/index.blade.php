@extends('layout')
@section('content')
   
                <div class="card">
                    <div class="card-header">
                        <h2>Zaposlenici vrtića</h2>
                    </div>
                    <div class="card-body">
                        <a href="{{ url('/zaposlenici/create') }}" class="btn btn-success btn-sm" title="Dodaj novog zaposlenika">
                            <i class="fa fa-plus" aria-hidden="true"></i> Add New
                        </a>
                        <br/>
                        <br/>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Ime</th>
                                        <th>Prezime</th>
                                        <th>Godiste</th>
                                        <th>Adresa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($zaposlenici as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->ime }}</td>
                                        <td>{{ $item->prezime }}</td>
                                        <td>{{ $item->godiste }}</td>
                                        <td>{{ $item->adresa }}</td>
 
                                        <td>
                                            <a href="{{ url('/zaposlenici/' . $item->id) }}" title="View Zaposlenik"><button class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> View</button></a>
                                            <a href="{{ url('/zaposlenici/' . $item->id . '/edit') }}" title="Edit Zaposlenik"><button class="btn btn-primary btn-sm"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Edit</button></a>
 
                                            <form method="POST" action="{{ url('/zaposlenici' . '/' . $item->id) }}" accept-charset="UTF-8" style="display:inline">
                                                {{ method_field('DELETE') }}
                                                {{ csrf_field() }}
                                                <button type="submit" class="btn btn-danger btn-sm" title="Delete Zaposlenik" onclick="return confirm(&quot;Confirm delete?&quot;)"><i class="fa fa-trash-o" aria-hidden="true"></i> Delete</button>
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