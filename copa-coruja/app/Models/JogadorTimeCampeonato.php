<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JogadorTimeCampeonato extends Model
{
    protected $table = 'jogador_time_campeonato';
    public $timestamps = false;

    public function jogador()
    {
        return $this->belongsTo(Jogador::class);
    }

    public function timeCampeonato()
    {
        return $this->belongsTo(TimeCampeonato::class);
    }
}
