<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use App\Models\Sala;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->isAdmin()) {
            $totalSalas = Sala::where('ativo', true)->count();
            $totalReservas = Reserva::where('status', 'confirmada')->count();
            $totalProfessores = User::where('tipo_usuario', 'professor')->count();
            
            $reservasRecentes = Reserva::with(['sala', 'user'])
                ->where('status', 'confirmada')
                ->latest()
                ->take(5)
                ->get();

            $reservasPorSala = Reserva::select('salas.nome', DB::raw('COUNT(*) as total'))
                ->join('salas', 'reservas.sala_id', '=', 'salas.id')
                ->where('reservas.status', 'confirmada')
                ->groupBy('salas.nome')
                ->get();

            return view('dashboard.admin', compact(
                'totalSalas',
                'totalReservas',
                'totalProfessores',
                'reservasRecentes',
                'reservasPorSala'
            ));
        }

        // Dashboard do Professor
        $minhasReservas = $user->reservas()->with('sala')->latest()->take(5)->get();
        $totalMinhasReservas = $user->reservas()->count();

        // Reservas de hoje
        $reservasHoje = $user->reservas()
            ->whereDate('data_inicio', today())
            ->where('status', 'confirmada')
            ->count();

        // Próximas reservas (futuras)
        $proximasReservas = $user->reservas()
            ->where('data_inicio', '>', now())
            ->where('status', 'confirmada')
            ->count();

        // Lista de próximas reservas para o card
        $proximasReservasList = $user->reservas()
            ->with('sala')
            ->where('data_inicio', '>', now())
            ->where('status', 'confirmada')
            ->orderBy('data_inicio')
            ->take(3)
            ->get();

        return view('dashboard.professor', compact(
            'minhasReservas', 
            'totalMinhasReservas',
            'reservasHoje',
            'proximasReservas',
            'proximasReservasList'
        ));
    }
}