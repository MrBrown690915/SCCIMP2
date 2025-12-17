<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mcaja extends Model
{
    protected $table = 'mcajas';

    protected $fillable = [
        'tipo',
        'monto',
        'desc'
    ];

    public function arqueo(){
        return $this->belongsTo(Arqueo::class);
    }
}
