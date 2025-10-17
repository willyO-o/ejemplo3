@extends('layouts.app')

@section('template_title')
    Multimedia Productos
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Multimedia Productos') }}
                            </span>

                             <div class="float-right">
                                <a href="{{ route('multimedia-productos.create') }}" class="btn btn-primary btn-sm float-right"  data-placement="left">
                                  {{ __('Create New') }}
                                </a>
                              </div>
                        </div>
                    </div>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success m-4">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <div class="card-body bg-white">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="thead">
                                    <tr>
                                        <th>No</th>
                                        
									<th >Url Multimedia</th>
									<th >Tipo Multimedia</th>
									<th >Producto Id</th>
									<th >Es Principal</th>

                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($multimediaProductos as $multimediaProducto)
                                        <tr>
                                            <td>{{ ++$i }}</td>
                                            
										<td >{{ $multimediaProducto->url_multimedia }}</td>
										<td >{{ $multimediaProducto->tipo_multimedia }}</td>
										<td >{{ $multimediaProducto->producto_id }}</td>
										<td >{{ $multimediaProducto->es_principal }}</td>

                                            <td>
                                                <form action="{{ route('multimedia-productos.destroy', $multimediaProducto->id) }}" method="POST">
                                                    <a class="btn btn-sm btn-primary " href="{{ route('multimedia-productos.show', $multimediaProducto->id) }}"><i class="fa fa-fw fa-eye"></i> {{ __('Show') }}</a>
                                                    <a class="btn btn-sm btn-success" href="{{ route('multimedia-productos.edit', $multimediaProducto->id) }}"><i class="fa fa-fw fa-edit"></i> {{ __('Edit') }}</a>
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="event.preventDefault(); confirm('Are you sure to delete?') ? this.closest('form').submit() : false;"><i class="fa fa-fw fa-trash"></i> {{ __('Delete') }}</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {!! $multimediaProductos->withQueryString()->links() !!}
            </div>
        </div>
    </div>
@endsection
