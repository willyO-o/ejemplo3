@extends('layouts.app')

@section('template_title')
    {{ $producto->name ?? __('Show') . ' ' . __('Producto') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Producto</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('productos.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">

                        <div class="form-group mb-2 mb20">
                            <strong>Nombre Producto:</strong>
                            {{ $producto->nombre_producto }}
                        </div>
                        <div class="form-group mb-2 mb20">
                            <strong>Descripcion Producto:</strong>
                            {{ $producto->descripcion_producto }}
                        </div>
                        <div class="form-group mb-2 mb20">
                            <strong>Precio Producto:</strong>
                            {{ $producto->precio_producto }}
                        </div>
                        <div class="form-group mb-2 mb20">
                            <strong>Stock Producto:</strong>
                            {{ $producto->stock_producto }}
                        </div>
                        <div class="form-group mb-2 mb20">
                            <strong>Estado Producto:</strong>
                            {{ $producto->estado_producto }}
                        </div>
                        <div class="form-group mb-2 mb20">
                            <strong>Categoria:</strong>
                            {{ $producto->categoria->nombre_categoria }}
                        </div>

                    </div>

                </div>

                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Imagenes</h5>
                        <div class="row">

                            @foreach ($producto->multimediaProductos as $archivo)
                                <div class="col-md-6">
                                    <img  class="img-fluid" src="{{ url('/storage/' . $archivo->url_multimedia) }}" alt="">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
