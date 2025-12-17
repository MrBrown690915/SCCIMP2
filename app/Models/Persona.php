<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Persona extends Model
{

    use HasFactory;

    protected $fillable = [
        'razon_social',
        'ci',
        'nombre',
        'direccion',
        'tipo',
        'telefono',
        'correo',
        'estado'
    ];

    public function compras(){
        return $this->hasMany(Compra::class);
    }

    public function ventas(){
        return $this->hasMany(Venta::class);
    }

    public function vlocals(){
        return $this->hasMany(VInventario::class);
    }

    public function operaciones(){
        return $this->hasMany(Operacion::class);
    }
}
