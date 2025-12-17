<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Arqueo extends Model
{
    protected $table = 'arqueos';

    protected $fillable = [
        'fecha_apertura',
        'fecha_cierre',
        'monto_inicial',
        'monto_final',
        'observ',
        'local_id',
        'user_id'
    ];

    public function local(){
        return $this->belongsTo(Local::class);
    }

    public function usuario(){
        return $this->belongsTo(User::class);
    }

    public function mcajas(){
        return $this->hasMany(Mcaja::class);
    }
}
