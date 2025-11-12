<?php

namespace App\Http\Controllers;

use App\Models\Sala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SalaController extends Controller
{
    public function index()
    {
        $salas = Sala::where('ativo', true)->get();
        return view('salas.index', compact('salas'));
    }

    public function create()
    {
        Gate::authorize('admin');
        return view('salas.create');
    }

    public function store(Request $request)
    {
        Gate::authorize('admin');
        
        $request->validate([
            'nome' => 'required|string|max:255|unique:salas',
            'capacidade' => 'required|integer|min:1',
            'descricao' => 'nullable|string',
        ]);

        Sala::create($request->all());

        return redirect()->route('salas.index')
            ->with('success', 'Sala criada com sucesso!');
    }

    public function show(Sala $sala)
    {
        $reservas = $sala->reservas()->with('user')->latest()->get();
        return view('salas.show', compact('sala', 'reservas'));
    }

    public function edit(Sala $sala)
    {
        Gate::authorize('admin');
        return view('salas.edit', compact('sala'));
    }

    public function update(Request $request, Sala $sala)
    {
        Gate::authorize('admin');
        
        $request->validate([
            'nome' => 'required|string|max:255|unique:salas,nome,' . $sala->id,
            'capacidade' => 'required|integer|min:1',
            'descricao' => 'nullable|string',
        ]);

        $sala->update($request->all());

        return redirect()->route('salas.index')
            ->with('success', 'Sala atualizada com sucesso!');
    }

    public function destroy(Sala $sala)
    {
        Gate::authorize('admin');
        
        if ($sala->reservas()->where('data_fim', '>', now())->exists()) {
            return redirect()->route('salas.index')
                ->with('error', 'Não é possível excluir uma sala com reservas futuras!');
        }

        $sala->update(['ativo' => false]);

        return redirect()->route('salas.index')
            ->with('success', 'Sala desativada com sucesso!');
    }
}