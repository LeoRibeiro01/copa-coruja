<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstatisticasTimePartida extends Model
{
    protected $fillable = ['partida_id', 'equipe_id', 'gols', 'cartoes_amarelos', 'cartoes_vermelhos'];

    public function partida()
    {
        return $this->belongsTo(Partida::class);
    }

    public function equipe()
    {
        return $this->belongsTo(Time::class, 'equipe_id');
    }
}
