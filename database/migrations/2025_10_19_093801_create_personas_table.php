<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('personas', function (Blueprint $table) {
            $table->id();

            $table->enum('razon_social', ['Persona Natural','Persona Juridica','MYPIME','TCP','sin especificar'])->default('sin especificar');
            $table->string('ci', 11)->unique();
            $table->string('nombre', 80);
            $table->string('direccion', 80);
            $table->enum('tipo', ['Cliente','Proveedor','sin especificar'])->default('sin especificar');
            $table->string('telefono', 20)->nullable();
            $table->string('correo')->nullable()->unique();
            $table->string('contrato', 80)->nullable();
            $table->tinyInteger('estado')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
