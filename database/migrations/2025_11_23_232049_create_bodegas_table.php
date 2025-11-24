<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('bodegas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo', 5)->unique();
            $table->string('nombre', 100);
            $table->string('direccion', 150);
            $table->integer('dotacion');
            $table->enum('estado', ['Activada', 'Desactivada'])->default('Activada');
            $table->timestamps();
        });

        // Tabla pivote para la relación bodega - encargado
        Schema::create('bodega_encargado', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bodega_id')->constrained()->onDelete('cascade');
            $table->foreignId('encargado_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('bodega_encargado');
        Schema::dropIfExists('bodegas');
    }
};
