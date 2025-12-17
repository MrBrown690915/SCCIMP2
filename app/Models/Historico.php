<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Historico extends Model
{
    use HasFactory;

    protected $table = 'historicos';

    protected $fillable = [
        'tipo',
        'descripcion',
        'monto',
        'fecha',
        'local_id'
    ];

    public function local(){
        return $this->belongsTo(Local::class);
    }

}
