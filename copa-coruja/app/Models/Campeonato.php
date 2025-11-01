<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campeonato extends Model
{
    protected $fillable = ['nome', 'ano', 'numero_de_times', 'descricao'];

    // Times participantes
    public function times()
    {
        return $this->belongsToMany(Time::class, 'time_campeonato', 'campeonato_id', 'time_id');
    }

    // Partidas do campeonato
    public function partidas()
    {
        return $this->hasMany(Partida::class);
    }
}
