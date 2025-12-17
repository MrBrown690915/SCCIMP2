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
        Schema::create('inventarios', function (Blueprint $table) {
            $table->id();

            $table->string('codigo', 50);
            $table->string('nombre');
            $table->integer('stock')->unsigned()->default(0);
            $table->integer('stock_min')->unsigned()->default(10);
            $table->decimal('precio_venta',8,2)->unsigned()->default(0);
            $table->string('categoria');
            $table->string('medida');
            $table->date('fecha');
            $table->boolean('estado')->default(true);

            $table->foreignId('local_id')->constrained('locals')
                ->onDelete('cascade');

            $table->foreignId('user_id')->constrained('users')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventarios');
    }
};
