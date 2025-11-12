<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Sala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservaController extends Controller
{
    public function index()
    {
        $reservas = Auth::user()->reservas()->with('sala')->latest()->get();
        return view('reservas.index', compact('reservas'));
    }

    public function create()
    {
        $salas = Sala::where('ativo', true)->get();
        return view('reservas.create', compact('salas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'sala_id' => 'required|exists:salas,id',
            'data_inicio' => 'required|date|after:now',
            'data_fim' => 'required|date|after:data_inicio',
            'motivo' => 'required|string|min:10|max:500',
        ]);

        // Verificar conflito de horários
        $conflito = Reserva::disponivel(
            $request->sala_id,
            $request->data_inicio,
            $request->data_fim
        )->exists();

        if ($conflito) {
            return back()->withErrors([
                'data_inicio' => 'Já existe uma reserva para este horário!'
            ])->withInput();
        }

        Reserva::create([
            'sala_id' => $request->sala_id,
            'user_id' => Auth::id(),
            'data_inicio' => $request->data_inicio,
            'data_fim' => $request->data_fim,
            'motivo' => $request->motivo,
        ]);

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva criada com sucesso!');
    }

    public function show(Reserva $reserva)
    {
        if (Auth::user()->cannot('view', $reserva)) {
            abort(403);
        }

        return view('reservas.show', compact('reserva'));
    }

    public function edit(Reserva $reserva)
    {
        if (Auth::user()->cannot('update', $reserva)) {
            abort(403);
        }

        $salas = Sala::where('ativo', true)->get();
        return view('reservas.edit', compact('reserva', 'salas'));
    }

    public function update(Request $request, Reserva $reserva)
    {
        if (Auth::user()->cannot('update', $reserva)) {
            abort(403);
        }

        $request->validate([
            'sala_id' => 'required|exists:salas,id',
            'data_inicio' => 'required|date|after:now',
            'data_fim' => 'required|date|after:data_inicio',
            'motivo' => 'required|string|min:10|max:500',
        ]);

        // Verificar conflito de horários (excluindo a própria reserva)
        $conflito = Reserva::disponivel(
            $request->sala_id,
            $request->data_inicio,
            $request->data_fim,
            $reserva->id
        )->exists();

        if ($conflito) {
            return back()->withErrors([
                'data_inicio' => 'Já existe uma reserva para este horário!'
            ])->withInput();
        }

        $reserva->update($request->all());

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva atualizada com sucesso!');
    }

    public function destroy(Reserva $reserva)
    {
        if (Auth::user()->cannot('delete', $reserva)) {
            abort(403);
        }

        $reserva->delete();

        return redirect()->route('reservas.index')
            ->with('success', 'Reserva cancelada com sucesso!');
    }

    public function disponibilidade(Request $request)
    {
        // Se for GET, mostra o formulário com data atual
        if ($request->isMethod('get')) {
            $salas = Sala::where('ativo', true)->get();
            $dataSelecionada = date('Y-m-d');
            
            // Gerar horários do dia (das 07:00 às 22:00, de hora em hora)
            $horarios = [];
            for ($hora = 7; $hora <= 22; $hora++) {
                $horarios[] = [
                    'inicio' => sprintf('%02d:00', $hora),
                    'fim' => sprintf('%02d:00', $hora + 1)
                ];
            }
            
            return view('reservas.disponibilidade', compact('salas', 'dataSelecionada', 'horarios'));
        }

        // Se for POST, faz a consulta
        $request->validate([
            'data' => 'required|date',
        ]);

        $salas = Sala::where('ativo', true)->get();
        $dataSelecionada = $request->data;

        // Gerar horários do dia (das 07:00 às 22:00, de hora em hora)
        $horarios = [];
        for ($hora = 7; $hora <= 22; $hora++) {
            $horarios[] = [
                'inicio' => sprintf('%02d:00', $hora),
                'fim' => sprintf('%02d:00', $hora + 1)
            ];
        }

        return view('reservas.disponibilidade', compact('salas', 'dataSelecionada', 'horarios'));
    }
}