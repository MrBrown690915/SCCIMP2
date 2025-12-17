<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Producto extends Model
{
    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'fech_vencto',
        'categoria_id',
        'medida_id',
        'user_id',
    ];

    public function compras(){
        return $this->belongsToMany(Compra::class)
                    ->withTimestamps()
                    ->withPivot('cantidad','precio_compra','precio_venta');
    }

    public function ventas(){
        return $this->belongsToMany(Venta::class)
                    ->withTimestamps()
                    ->withPivot('cantidad','precio_venta');
    }

    public function categoria(){
        return $this->belongsTo(Categoria::class);
    }

    public function medida(){
        return $this->belongsTo(Medida::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function handleUploadImage($image){
        $file = $image;
        $name = time() . $file->getClientOriginalName();
        $file->move(public_path().'/img/productos/',$name);
        //Storage::putFileAs('/public/productos/',$file,$name,'public');

        return $name;
    }
}
