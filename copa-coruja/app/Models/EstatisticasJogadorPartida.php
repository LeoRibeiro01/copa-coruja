<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstatisticasJogadorPartida extends Model
{
    protected $fillable = ['jogador_id', 'partida_id', 'gols', 'cartoes_amarelos', 'cartoes_vermelhos'];

    public function partida()
    {
        return $this->belongsTo(Partida::class);
    }

    public function jogador()
    {
        return $this->belongsTo(Jogador::class);
    }
}
