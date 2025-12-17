<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $fillable = [
        'fecha',
        'total',
        'comprobante',
        'tip_comprobante',
        'estado',
        'persona_id'
    ];

    public function persona(){
        return $this->belongsTo(Persona::class);
    }

    public function detalles(){
        return $this->hasMany(DetalleCompra::class);
    }

    public function productos(){
        return $this->belongsToMany(Producto::class)
                    ->withTimestamps()
                    ->withPivot('cantidad','precio_compra','precio_venta');
    }
}
