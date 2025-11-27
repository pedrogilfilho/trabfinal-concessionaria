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
        Schema::create('carros', function (Blueprint $table) {
            $table->id();
            $table->string('marca', 100);
            $table->string('modelo', 100);
            $table->integer('ano');
            $table->integer('preco');
            $table->text('descricao')->nullable();
            $table->string('imagem_url', 500)->nullable();
            $table->string('imagem_path', 500)->nullable();
            $table->timestamps();
            
            // Índices para melhor performance
            $table->index('marca');
            $table->index('ano');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('carros');
    }
};
