<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jogador extends Model
{
    protected $fillable = ['nome'];

    public function timeCampeonatos()
    {
        return $this->belongsToMany(TimeCampeonato::class, 'jogador_time_campeonato',
            'jogador_id', 'time_campeonato_id');
    }

    public function estatisticasPartidas()
    {
        return $this->hasMany(EstatisticasJogadorPartida::class);
    }
}
    