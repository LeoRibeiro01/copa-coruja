<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Time extends Model
{
    protected $fillable = ['nome'];

    // Times participando de campeonatos
    public function campeonatos()
    {
        return $this->belongsToMany(Campeonato::class, 'time_campeonato', 'time_id', 'campeonato_id');
    }

    // Partidas onde é equipe A
    public function partidasComoEquipeA()
    {
        return $this->hasMany(Partida::class, 'equipe_a_id');
    }

    // Partidas onde é equipe B
    public function partidasComoEquipeB()
    {
        return $this->hasMany(Partida::class, 'equipe_b_id');
    }

    // Estatísticas por partida
    public function estatisticasPartidas()
    {
        return $this->hasMany(EstatisticasTimePartida::class, 'equipe_id');
    }
}
