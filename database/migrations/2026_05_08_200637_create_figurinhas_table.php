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
        Schema::create('figurinhas', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_selecao',3);
            $table->string('codigo',5);
            $table->string('grupo', 1)->nullable();
            $table->string('selecao', 16);
            $table->string('nome', 30);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('figurinhas');
    }
};
