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
        Schema::create('productos', function (Blueprint $table) {
            $table->id();

            $table->string('codigo', 50)->unique()->nullable();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->integer('stock')->unsigned()->default(0);
            $table->integer('stock_min')->unsigned()->default(10);
            $table->decimal('precio_venta',8,2)->unsigned()->default(0);
            $table->boolean('estado')->default(true);

            $table->unsignedBigInteger('categoria_id');
            $table->foreign('categoria_id')
                ->references('id')
                ->on('categorias');

            $table->unsignedBigInteger('medida_id');
            $table->foreign('medida_id')
                ->references('id')
                ->on('medidas');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
