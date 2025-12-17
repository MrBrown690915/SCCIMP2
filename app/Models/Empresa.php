<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Local;

class Empresa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'provincia',
        'direccion',
        'cp',
        'nit',
        'telef',
        'email'
    ];

    public function locals(){
        return $this->hasMany(Local::class);
    }

    public function users(){
        return $this->hasMany(User::class);
    }

}
