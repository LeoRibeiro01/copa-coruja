<?php

namespace App\Http\Controllers;

use App\Models\Time;
use App\Models\Campeonato;
use Illuminate\Http\Request;

class TimeController extends Controller
{
    public function index()
    {
        $times = Time::with('campeonatos')->get();
        return view('times.index', compact('times'));
    }

    public function create()
    {
        $campeonatos = Campeonato::all();
        return view('times.create', compact('campeonatos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:50',
            'campeonatos' => 'nullable|array',
        ]);

        $time = Time::create([
            'nome' => $request->nome,
        ]);

        if ($request->has('campeonatos')) {
            $time->campeonatos()->attach($request->campeonatos);
        }

        return redirect()->route('times.index')->with('success', 'Time criado com sucesso!');
    }

    public function show(Time $time)
    {
        $time->load('campeonatos', 'jogadores');
        return view('times.show', compact('time'));
    }

    public function edit(Time $time)
    {
        $campeonatos = Campeonato::all();
        $time->load('campeonatos');
        return view('times.edit', compact('time', 'campeonatos'));
    }

    public function update(Request $request, Time $time)
    {
        $request->validate([
            'nome' => 'required|string|max:50',
            'campeonatos' => 'nullable|array',
        ]);

        $time->update([
            'nome' => $request->nome,
        ]);

        $time->campeonatos()->sync($request->campeonatos ?? []);

        return redirect()->route('times.index')->with('success', 'Time atualizado com sucesso!');
    }

    public function destroy(Time $time)
    {
        $time->campeonatos()->detach();
        $time->delete();

        return redirect()->route('times.index')->with('success', 'Time excluído com sucesso!');
    }
}
