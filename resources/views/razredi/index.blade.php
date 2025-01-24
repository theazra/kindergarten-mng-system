@extends('layout')
@section('content')
   
                <div class="card">
                    <div class="card-header">
                        <h2>Grupe</h2>
                    </div>
                    <div class="card-body">
                        <a href="{{ url('/razredi/create') }}" class="btn btn-success btn-sm" title="Kreiraj novu grupu">
                            <i class="fa fa-plus" aria-hidden="true"></i> Add New
                        </a>
                        <br/>
                        <br/>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Naziv razreda</th>
                                        <th>Uzrast</th>
                                        <th>Voditelj grupe</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($razredi as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->naziv_razreda }}</td>
                                        <td>{{ $item->uzrast }}</td>
                                        <td>{{ $item->zaposlenik ? $item->zaposlenik->ime : 'Nema voditelja' }}</td>

 
                                        <td>
                                            <a href="{{ url('/razredi/' . $item->id) }}" title="View Razred"><button class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> View</button></a>
                                            <a href="{{ url('/razredi/' . $item->id . '/edit') }}" title="Edit Razred"><button class="btn btn-primary btn-sm"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Edit</button></a>
 
                                            <form method="POST" action="{{ url('/razredi' . '/' . $item->id) }}" accept-charset="UTF-8" style="display:inline">
                                                {{ method_field('DELETE') }}
                                                {{ csrf_field() }}
                                                <button type="submit" class="btn btn-danger btn-sm" title="Delete Razred" onclick="return confirm(&quot;Confirm delete?&quot;)"><i class="fa fa-trash-o" aria-hidden="true"></i> Delete</button>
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