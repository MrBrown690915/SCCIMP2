<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventario extends Model
{
    protected $fillable = [
        'codigo',
        'nombre',
        'stock',
        'stock_min',
        'fecha',
        'local_id',
        'categoria_id',
        'medida_id',
        'user_id',
        'precio_venta',
    ];

    public function local(){
        return $this->belongsTo(Local::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function operaciones(){
        return $this->hasMany(Operacion::class);
    }

    public function detalles(){
        return $this->hasMany(DetalleInventario::class);
    }

    public function ventas(){
        return $this->belongsToMany(Venta::class)
                    ->withTimestamps()
                    ->withPivot('cantidad','precio_venta');
    }

}
