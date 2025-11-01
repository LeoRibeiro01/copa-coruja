<?php

namespace App\Http\Controllers;

use App\Models\Partida;
use App\Models\Campeonato;
use App\Models\Time;
use Illuminate\Http\Request;

class PartidaController extends Controller
{
    // Lista todas as partidas
    public function index()
    {
        $partidas = Partida::with(['campeonato', 'equipeA', 'equipeB'])->get();
        return view('partidas.index', compact('partidas'));
    }

    // Exibe formulário para criar uma nova partida
    public function create()
    {
        $campeonatos = Campeonato::all();
        $times = Time::all();
        return view('partidas.create', compact('campeonatos', 'times'));
    }

    // Armazena nova partida no banco
    public function store(Request $request)
    {
        $validated = $request->validate([
            'data_hora' => 'required|date',
            'local' => 'required|string|max:100',
            'fase' => 'required|string|max:50',
            'finalizado' => 'boolean',
            'campeonato_id' => 'required|exists:campeonatos,id',
            'equipe_a_id' => 'required|exists:times,id|different:equipe_b_id',
            'equipe_b_id' => 'required|exists:times,id|different:equipe_a_id',
        ]);

        Partida::create($validated);

        return redirect()->route('partidas.index')->with('success', 'Partida criada com sucesso!');
    }

    // Exibe detalhes de uma partida específica
    public function show(Partida $partida)
    {
        $partida->load(['campeonato', 'equipeA', 'equipeB']);
        return view('partidas.show', compact('partida'));
    }

    // Exibe o formulário de edição
    public function edit(Partida $partida)
    {
        $campeonatos = Campeonato::all();
        $times = Time::all();
        return view('partidas.edit', compact('partida', 'campeonatos', 'times'));
    }

    // Atualiza a partida
    public function update(Request $request, Partida $partida)
    {
        $validated = $request->validate([
            'data_hora' => 'required|date',
            'local' => 'required|string|max:100',
            'fase' => 'required|string|max:50',
            'finalizado' => 'boolean',
            'campeonato_id' => 'required|exists:campeonatos,id',
            'equipe_a_id' => 'required|exists:times,id|different:equipe_b_id',
            'equipe_b_id' => 'required|exists:times,id|different:equipe_a_id',
        ]);

        $partida->update($validated);

        return redirect()->route('partidas.index')->with('success', 'Partida atualizada com sucesso!');
    }

    // Exclui uma partida
    public function destroy(Partida $partida)
    {
        $partida->delete();
        return redirect()->route('partidas.index')->with('success', 'Partida excluída com sucesso!');
    }
}
