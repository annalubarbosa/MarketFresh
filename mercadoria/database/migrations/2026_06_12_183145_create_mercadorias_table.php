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
        Schema::create('mercadorias', function (Blueprint $table) {
            $table->id();
            $table->string('nome');
            $table->string('fornecedor');
            $table->decimal('preco', 10,2)->default(0.00);
            $table->integer('quantidade')->default(0);
            $table->string('marca');
            $table->enum('medida', ['kg', 'litro', 'unidade']);
            $table->string('codigo_barra');
            $table->integer('estoque_minimo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mercadorias');
    }
};
