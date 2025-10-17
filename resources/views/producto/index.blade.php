@extends('layouts.app')

@section('template_title')
    Productos
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header">
                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <span id="card_title">
                                {{ __('Productos') }}
                            </span>

                            <div class="float-right">
                                <a href="{{ route('productos.create') }}"
                                    class="btn btn-primary btn-sm float-right boton-evento" data-placement="left">
                                    {{ __('Crear Nuevo') }}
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
                            <table class="table table-striped table-hover" id="tabla-productos">
                                <thead>
                                    <tr>
                                        <th>No</th>

                                        <th>Nombre Producto</th>
                                        <th>Precio Producto</th>
                                        <th>Stock Producto</th>
                                        <th>Estado Producto</th>
                                        <th>Categoria Id</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>



    </div>

    <!-- Modal -->
    <div class="modal fade" id="modal-formulario" tabindex="-1" role="dialog" aria-labelledby="exampleModalSignTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-body p-0">
                    <div class="card card-plain">
                        <div class="card-header pb-0 text-left">
                            <h5 class="">Producto</h5>
                        </div>
                        <div class="card-body pb-3" id="contenido-modal">

                        </div>
                        <div class="card-footer text-center pt-0 px-sm-4 px-1">

                            <button class=" btn btn-danger" data-bs-dismiss="modal" aria-label="Close">
                                Cerrar

                            </button>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
@endsection


@section('css')
    <link rel="stylesheet" href="//cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
@endsection

@section('js')
    <script src="//cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>

    <script src="https://unpkg.com/dropzone@5/dist/min/dropzone.min.js"></script>



    <script  src="{{ url('assets/js/admin/productos.js')}}">


    </script>
@endsection
