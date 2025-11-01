<?php

namespace App\Http\Controllers;

use App\Models\Jogador;
use App\Models\Time;
use App\Models\Campeonato;
use Illuminate\Http\Request;

class JogadorController extends Controller
{
    public function index()
    {
        $jogadores = Jogador::with('times')->get();
        return view('jogadores.index', compact('jogadores'));
    }

    public function create()
    {
        $times = Time::all();
        $campeonatos = Campeonato::all();
        return view('jogadores.create', compact('times', 'campeonatos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:50',
            'time_id' => 'required|exists:times,id',
            'campeonato_id' => 'required|exists:campeonatos,id',
        ]);

        $jogador = Jogador::create([
            'nome' => $request->nome,
        ]);

        // Relacionamento via pivot (JogadorTimeCampeonato)
        $jogador->times()->attach($request->time_id, ['campeonato_id' => $request->campeonato_id]);

        return redirect()->route('jogadores.index')->with('success', 'Jogador cadastrado com sucesso!');
    }

    public function show(Jogador $jogador)
    {
        $jogador->load('times');
        return view('jogadores.show', compact('jogador'));
    }

    public function edit(Jogador $jogador)
    {
        $times = Time::all();
        $campeonatos = Campeonato::all();
        return view('jogadores.edit', compact('jogador', 'times', 'campeonatos'));
    }

    public function update(Request $request, Jogador $jogador)
    {
        $request->validate([
            'nome' => 'required|string|max:50',
            'time_id' => 'required|exists:times,id',
            'campeonato_id' => 'required|exists:campeonatos,id',
        ]);

        $jogador->update(['nome' => $request->nome]);

        $jogador->times()->sync([
            $request->time_id => ['campeonato_id' => $request->campeonato_id],
        ]);

        return redirect()->route('jogadores.index')->with('success', 'Jogador atualizado com sucesso!');
    }

    public function destroy(Jogador $jogador)
    {
        $jogador->times()->detach();
        $jogador->delete();

        return redirect()->route('jogadores.index')->with('success', 'Jogador removido!');
    }
}
