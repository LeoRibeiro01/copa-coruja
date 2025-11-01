<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partida extends Model
{
    protected $fillable = ['data_hora', 'local', 'fase', 'finalizado', 'campeonato_id', 'equipe_a_id', 'equipe_b_id'];

    public function campeonato()
    {
        return $this->belongsTo(Campeonato::class);
    }

    public function equipeA()
    {
        return $this->belongsTo(Time::class, 'equipe_a_id');
    }

    public function equipeB()
    {
        return $this->belongsTo(Time::class, 'equipe_b_id');
    }

    public function estatisticasTime()
    {
        return $this->hasMany(EstatisticasTimePartida::class, 'partida_id');
    }

    public function estatisticasJogador()
    {
        return $this->hasMany(EstatisticasJogadorPartida::class, 'partida_id');
    }
}
