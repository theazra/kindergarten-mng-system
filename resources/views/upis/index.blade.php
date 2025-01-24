@extends('layout')
@section('content')
   
                <div class="card">
                    <div class="card-header">
                        <h2>Upis polaznika u sport/aktivnosti</h2>
                    </div>
                    <div class="card-body">
                        <a href="{{ url('/upis/create') }}" class="btn btn-success btn-sm" title="Upis u novu grupu">
                            <i class="fa fa-plus" aria-hidden="true"></i> Add New
                        </a>
                        <br/>
                        <br/>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Naziv aktivnosti</th>
                                        <th>ID polaznika</th>
                                        <th>Datum</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($upis as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->course->naziv_grupe }}</td> 
                                        <td>{{ $item->id_polaznika }}</td>
                                        <td>{{ $item->datum_polaska }}</td>

 
                                        <td>
                                            <a href="{{ url('/upis/' . $item->id) }}" title="View Upis"><button class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> View</button></a>
                                            <a href="{{ url('/upis/' . $item->id . '/edit') }}" title="Edit Upis"><button class="btn btn-primary btn-sm"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Edit</button></a>
 
                                            <form method="POST" action="{{ url('/upis' . '/' . $item->id) }}" accept-charset="UTF-8" style="display:inline">
                                                {{ method_field('DELETE') }}
                                                {{ csrf_field() }}
                                                <button type="submit" class="btn btn-danger btn-sm" title="Delete Upis" onclick="return confirm(&quot;Confirm delete?&quot;)"><i class="fa fa-trash-o" aria-hidden="true"></i> Delete</button>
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