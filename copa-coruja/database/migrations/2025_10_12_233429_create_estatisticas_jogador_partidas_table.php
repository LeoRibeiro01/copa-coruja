<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('estatisticas_jogador_partida', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jogador_id')->constrained('jogadores')->onDelete('cascade');
            $table->foreignId('partida_id')->constrained('partidas')->onDelete('cascade');
            $table->integer('gols')->default(0);
            $table->integer('cartoes_amarelos')->default(0);
            $table->integer('cartoes_vermelhos')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estatisticas_jogador_partida');
    }
};
