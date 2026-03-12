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
        Schema::create('abertura_chamados', function (Blueprint $table) {
            $table->id();
            $table->string('assunto')->nullable();
            $table->string('name')->nullable();
            $table->string('email_solicitante')->nullable();
            $table->string('prioridade')->nullable();
            $table->text('descricao')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('abertura_chamados');
    }
};
