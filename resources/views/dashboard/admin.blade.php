<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-1">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard Administrativo
                </h2>
                <p class="text-muted mb-0">
                    <small>Bem-vindo, {{ Auth::user()->name }}! Aqui está o resumo do sistema.</small>
                </p>
            </div>
            {{-- <div class="d-flex align-items-center">
                <div class="me-3">
                    <span class="badge bg-primary">
                        <i class="fas fa-user-shield me-1"></i>Administrador
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fas fa-sign-out-alt me-1"></i> Sair
                    </button>
                </form>
            </div> --}}
        </div>
    </x-slot>

    <div class="container-fluid">
        <!-- Estatísticas -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Salas Ativas</h5>
                                <h2 class="display-4">{{ $totalSalas }}</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-door-open fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Total Reservas</h5>
                                <h2 class="display-4">{{ $totalReservas }}</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-calendar-check fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Professores</h5>
                                <h2 class="display-4">{{ $totalProfessores }}</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-users fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Reservas Hoje</h5>
                                <h2 class="display-4">{{ $reservasRecentes->where('data_inicio', '>=', today())->count() }}</h2>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-calendar-day fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ações Rápidas -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">
                            <i class="fas fa-bolt me-2"></i>Ações Rápidas
                        </h5>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('salas.create') }}" class="btn btn-primary">
                                <i class="fas fa-door-open me-2"></i> Nova Sala
                            </a>
                            <a href="{{ route('users.create') }}" class="btn btn-success">
                                <i class="fas fa-user-plus me-2"></i> Novo Professor
                            </a>
                            <a href="{{ route('users.index') }}" class="btn btn-outline-primary">
                                <i class="fas fa-users me-2"></i> Gerenciar Professores
                            </a>
                            <a href="{{ route('salas.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-list me-2"></i> Ver Todas as Salas
                            </a>
                            <a href="{{ route('disponibilidade') }}" class="btn btn-outline-success">
                                <i class="fas fa-search me-2"></i> Ver Disponibilidade
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Reservas Recentes -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-history me-2"></i>Reservas Recentes
                        </h5>
                        <a href="{{ route('reservas.index') }}" class="btn btn-sm btn-outline-primary">
                            Ver Todas
                        </a>
                    </div>
                    <div class="card-body">
                        @if($reservasRecentes->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Sala</th>
                                            <th>Professor</th>
                                            <th>Data/Hora</th>
                                            <th>Motivo</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($reservasRecentes as $reserva)
                                        <tr>
                                            <td>
                                                <strong>{{ $reserva->sala->nome }}</strong>
                                            </td>
                                            <td>{{ $reserva->user->name }}</td>
                                            <td>
                                                <strong>{{ $reserva->data_inicio->format('d/m/Y') }}</strong><br>
                                                <small class="text-muted">
                                                    {{ $reserva->data_inicio->format('H:i') }} - {{ $reserva->data_fim->format('H:i') }}
                                                </small>
                                            </td>
                                            <td>{{ Str::limit($reserva->motivo, 50) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $reserva->status === 'confirmada' ? 'success' : 'warning' }}">
                                                    {{ ucfirst($reserva->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Nenhuma reserva encontrada.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar Direita -->
            <div class="col-md-4">
                <!-- Reservas por Sala -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-chart-pie me-2"></i>Reservas por Sala
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($reservasPorSala->count() > 0)
                            <ul class="list-group list-group-flush">
                                @foreach($reservasPorSala as $item)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $item->nome }}
                                    <span class="badge bg-primary rounded-pill">{{ $item->total }}</span>
                                </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted text-center">Nenhuma reserva por sala.</p>
                        @endif
                    </div>
                </div>

                <!-- Professores Ativos -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-chalkboard-teacher me-2"></i>Professores Ativos
                        </h5>
                    </div>
                    <div class="card-body">
                        @php
                            $professoresAtivos = \App\Models\User::where('tipo_usuario', 'professor')
                                ->withCount('reservas')
                                ->orderBy('reservas_count', 'desc')
                                ->take(5)
                                ->get();
                        @endphp
                        
                        @if($professoresAtivos->count() > 0)
                            <ul class="list-group list-group-flush">
                                @foreach($professoresAtivos as $professor)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong>{{ $professor->name }}</strong><br>
                                        <small class="text-muted">{{ $professor->email }}</small>
                                    </div>
                                    <span class="badge bg-info rounded-pill">{{ $professor->reservas_count }}</span>
                                </li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted text-center">Nenhum professor cadastrado.</p>
                        @endif
                    </div>
                </div>

                <!-- Links Rápidos -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-link me-2"></i>Links Rápidos
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('users.create') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-user-plus me-2"></i> Cadastrar Professor
                            </a>
                            <a href="{{ route('users.index') }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-users me-2"></i> Gerenciar Professores
                            </a>
                            <a href="{{ route('salas.create') }}" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-door-open me-2"></i> Nova Sala
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>