<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeCampeonato extends Model
{
    protected $table = 'time_campeonato';
    public $timestamps = false;

    public function time()
    {
        return $this->belongsTo(Time::class, 'time_id');
    }

    public function campeonato()
    {
        return $this->belongsTo(Campeonato::class, 'campeonato_id');
    }

    public function jogadores()
    {
        return $this->belongsToMany(Jogador::class, 'jogador_time_campeonato',
            'time_campeonato_id', 'jogador_id');
    }
}
