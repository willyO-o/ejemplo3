@if ($edit ?? false)
    <form role="form text-left" id="formulario-producto" method="POST" action="{{ route('productos.update', $producto->id) }}">
        @method('PUT')
    @else
        <form role="form text-left" id="formulario-producto" method="POST" action="{{ route('productos.store') }}">
@endif

@csrf

<div class="row padding-1 p-1">

    <div class="col-md-6">

        <div class="form-group mb-2 mb20">
            <label for="nombre_producto" class="form-label">{{ __('Nombre Producto') }}</label>
            <input type="text" name="nombre_producto"
                class="form-control @error('nombre_producto') is-invalid @enderror"
                value="{{ old('nombre_producto', $producto?->nombre_producto) }}" id="nombre_producto"
                placeholder="Nombre Producto">
            {!! $errors->first(
                'nombre_producto',
                '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>',
            ) !!}
        </div>
    </div>
    <div class="col-md-6">
        <div class="form-group mb-2 mb20">
            <label for="precio_producto" class="form-label">{{ __('Precio Producto') }}</label>
            <input type="number" name="precio_producto"
                class="form-control @error('precio_producto') is-invalid @enderror"
                value="{{ old('precio_producto', $producto?->precio_producto) }}" id="precio_producto"
                placeholder="Precio Producto">
            {!! $errors->first(
                'precio_producto',
                '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>',
            ) !!}
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group mb-2 mb20">
            <label for="descripcion_producto" class="form-label">{{ __('Descripcion Producto') }}</label>

            <textarea name="descripcion_producto" id="descripcion_producto" rows="6" class="form-control">{{ old('descripcion_producto', $producto?->descripcion_producto) }}</textarea>

        </div>
    </div>


    <div class="form-group mb-2 mb20">
        <label for="stock_producto" class="form-label">{{ __('Stock Producto') }}</label>
        <input type="number" name="stock_producto" class="form-control @error('stock_producto') is-invalid @enderror"
            value="{{ old('stock_producto', $producto?->stock_producto) }}" id="stock_producto"
            placeholder="Stock Producto">
        {!! $errors->first(
            'stock_producto',
            '<div class="invalid-feedback" role="alert"><strong>:message</strong></div>',
        ) !!}
    </div>
    <div class="form-group mb-2 mb20">
        <label for="estado_producto" class="form-label">{{ __('Estado Producto') }}</label>

        <select name="estado_producto" id="estado_producto" class="form-control">
            <option value="ACTIVO">Activo</option>
            <option value="INACTIVO">Inactivo</option>
            <option value="BORRADOR">Borrador</option>
        </select>


    </div>
    <div class="form-group">
        <label for="">Imagenes</label>
        <div class="my-dropzone dropzone border "  style="min-height: 150px"></div>
    </div>


    <div class="form-group mb-2 mb20">
        <label for="categoria_id" class="form-label">{{ __('Categoria') }}</label>

        <select name="categoria_id" id="categoria_id" class="form-select">

            @foreach ($categorias as $item)
                <option value="{{$item->id}}"> {{$item->nombre_categoria}} </option>
            @endforeach

        </select>


    </div>

</div>
<div class="col-md-12 mt20 mt-2">
    <button type="submit" class="btn btn-primary">{{ __('Submit') }}</button>
</div>
</div>

</form>
