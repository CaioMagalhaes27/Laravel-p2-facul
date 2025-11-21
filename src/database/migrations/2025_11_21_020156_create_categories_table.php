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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            // Requisito: nome (string). Adicionamos unique() para garantir nomes únicos.
            $table->string('nome', 100)->unique(); 
            // Requisito: descricao (texto opcional). Usamos text() e nullable().
            $table->text('descricao')->nullable(); 
            // Requisito: timestamps (created_at e updated_at).
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

