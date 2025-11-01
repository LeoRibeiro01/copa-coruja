<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $fillable = ['nome', 'email', 'senha'];

    // Se futuramente quiser associar a partidas que ele registrou, pode criar relacionamento aqui
}
