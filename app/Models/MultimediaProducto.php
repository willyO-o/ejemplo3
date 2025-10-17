<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class MultimediaProducto
 *
 * @property $id
 * @property $url_multimedia
 * @property $tipo_multimedia
 * @property $producto_id
 * @property $es_principal
 * @property $created_at
 * @property $updated_at
 *
 * @property Producto $producto
 * @package App
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class MultimediaProducto extends Model
{
    
    protected $perPage = 20;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['url_multimedia', 'tipo_multimedia', 'producto_id', 'es_principal'];


    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function producto()
    {
        return $this->belongsTo(\App\Models\Producto::class, 'producto_id', 'id');
    }
    
}
