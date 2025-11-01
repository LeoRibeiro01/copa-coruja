<?php

namespace App\Http\Controllers;

use App\Models\Campeonato;
use App\Models\Time;
use Illuminate\Http\Request;

class CampeonatoController extends Controller
{
    public function index()
    {
        $campeonatos = Campeonato::with('times')->get();
        return view('campeonatos.index', compact('campeonatos'));
    }

    public function create()
    {
        $times = Time::all();
        return view('campeonatos.create', compact('times'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'ano' => 'required|integer',
            'numero_de_times' => 'required|integer|min:2',
            'descricao' => 'nullable|string',
            'times' => 'nullable|array',
        ]);

        $campeonato = Campeonato::create([
            'nome' => $request->nome,
            'ano' => $request->ano,
            'numero_de_times' => $request->numero_de_times,
            'descricao' => $request->descricao,
        ]);

        // Relaciona os times selecionados
        if ($request->has('times')) {
            $campeonato->times()->attach($request->times);
        }

        return redirect()->route('campeonatos.index')->with('success', 'Campeonato criado com sucesso!');
    }

    public function show(Campeonato $campeonato)
    {
        $campeonato->load('times', 'partidas');
        return view('campeonatos.show', compact('campeonato'));
    }

    public function edit(Campeonato $campeonato)
    {
        $times = Time::all();
        $campeonato->load('times');
        return view('campeonatos.edit', compact('campeonato', 'times'));
    }

    public function update(Request $request, Campeonato $campeonato)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'ano' => 'required|integer',
            'numero_de_times' => 'required|integer|min:2',
            'descricao' => 'nullable|string',
            'times' => 'nullable|array',
        ]);

        $campeonato->update([
            'nome' => $request->nome,
            'ano' => $request->ano,
            'numero_de_times' => $request->numero_de_times,
            'descricao' => $request->descricao,
        ]);

        // Atualiza os times relacionados
        $campeonato->times()->sync($request->times ?? []);

        return redirect()->route('campeonatos.index')->with('success', 'Campeonato atualizado com sucesso!');
    }

    public function destroy(Campeonato $campeonato)
    {
        $campeonato->times()->detach();
        $campeonato->delete();

        return redirect()->route('campeonatos.index')->with('success', 'Campeonato excluído com sucesso!');
    }
}
