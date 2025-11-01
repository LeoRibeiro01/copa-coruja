<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('jogador_time_campeonatos', function (Blueprint $table) {
            $table->foreignId('jogador_id')->constrained('jogadores')->onDelete('cascade');
            $table->foreignId('time_id')->constrained('times')->onDelete('cascade');
            $table->foreignId('campeonato_id')->constrained('campeonatos')->onDelete('cascade');
            $table->primary(['jogador_id','time_id','campeonato_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jogador_time_campeonatos');
    }
};
