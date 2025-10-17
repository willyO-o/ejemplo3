<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2 mb20">
            <label for="url_multimedia" class="form-label">{{ __('Url Multimedia') }}</label>
            <input type="text" name="url_multimedia" class="form-control @error('url_multimedia') is-invalid @enderror" value="{{ old('url_multimedia', $multimediaProducto?->url_multimedia) }}" id="url_multimedia" placeholder="Url Multimedia">
            {!! $errors->first('url_multimedia', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="tipo_multimedia" class="form-label">{{ __('Tipo Multimedia') }}</label>
            <input type="text" name="tipo_multimedia" class="form-control @error('tipo_multimedia') is-invalid @enderror" value="{{ old('tipo_multimedia', $multimediaProducto?->tipo_multimedia) }}" id="tipo_multimedia" placeholder="Tipo Multimedia">
            {!! $errors->first('tipo_multimedia', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="producto_id" class="form-label">{{ __('Producto Id') }}</label>
            <input type="text" name="producto_id" class="form-control @error('producto_id') is-invalid @enderror" value="{{ old('producto_id', $multimediaProducto?->producto_id) }}" id="producto_id" placeholder="Producto Id">
            {!! $errors->first('producto_id', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>
        <div class="form-group mb-2 mb20">
            <label for="es_principal" class="form-label">{{ __('Es Principal') }}</label>
            <input type="text" name="es_principal" class="form-control @error('es_principal') is-invalid @enderror" value="{{ old('es_principal', $multimediaProducto?->es_principal) }}" id="es_principal" placeholder="Es Principal">
            {!! $errors->first('es_principal', '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>') !!}
        </div>

    </div>
    <div class="col-md-12 mt20 mt-2">
        <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
    </div>
</div>