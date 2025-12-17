<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $fillable = [
        'fecha',
        'total',
        'comprobante',
        'estado',
        'persona_id',
        'user_id'
    ];

    public function persona(){
        return $this->belongsTo(Persona::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function local(){
        return $this->belongsTo(Local::class);
    }

    public function inventarios(){
        return $this->belongsToMany(Inventario::class)
                    ->withTimestamps()
                    ->withPivot('cantidad','precio_venta');
    }

}
