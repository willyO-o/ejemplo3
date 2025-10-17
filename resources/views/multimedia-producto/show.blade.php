@extends('layouts.app')

@section('template_title')
    {{ $multimediaProducto->name ?? __('Show') . " " . __('Multimedia Producto') }}
@endsection

@section('content')
    <section class="content container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                        <div class="float-left">
                            <span class="card-title">{{ __('Show') }} Multimedia Producto</span>
                        </div>
                        <div class="float-right">
                            <a class="btn btn-primary btn-sm" href="{{ route('multimedia-productos.index') }}"> {{ __('Back') }}</a>
                        </div>
                    </div>

                    <div class="card-body bg-white">
                        
                                <div class="form-group mb-2 mb20">
                                    <strong>Url Multimedia:</strong>
                                    {{ $multimediaProducto->url_multimedia }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Tipo Multimedia:</strong>
                                    {{ $multimediaProducto->tipo_multimedia }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Producto Id:</strong>
                                    {{ $multimediaProducto->producto_id }}
                                </div>
                                <div class="form-group mb-2 mb20">
                                    <strong>Es Principal:</strong>
                                    {{ $multimediaProducto->es_principal }}
                                </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
