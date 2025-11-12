<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight mb-1">
                    <i class="fas fa-tachometer-alt me-2"></i>Meu Dashboard
                </h2>
                <p class="text-muted mb-0">
                    <small>Bem-vindo, {{ Auth::user()->name }}! Suas reservas e informações.</small>
                </p>
            </div>
            {{-- <div class="d-flex align-items-center">
                <div class="me-3">
                    <span class="badge bg-success">
                        <i class="fas fa-chalkboard-teacher me-1"></i>Professor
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
            <div class="col-md-4">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Minhas Reservas</h5>
                                <h2 class="display-4">{{ $totalMinhasReservas }}</h2>
                                <p class="card-text mb-0">
                                    <small>Total de reservas</small>
                                </p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-calendar-alt fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Reservas Hoje</h5>
                                <h2 class="display-4">{{ $reservasHoje }}</h2>
                                <p class="card-text mb-0">
                                    <small>{{ now()->format('d/m/Y') }}</small>
                                </p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-calendar-day fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="card-title">Próximas Reservas</h5>
                                <h2 class="display-4">{{ $proximasReservas }}</h2>
                                <p class="card-text mb-0">
                                    <small>Futuras</small>
                                </p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clock fa-2x"></i>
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
                            <a href="{{ route('reservas.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Nova Reserva
                            </a>
                            <a href="{{ route('disponibilidade') }}" class="btn btn-outline-success">
                                <i class="fas fa-search me-2"></i>Ver Disponibilidade
                            </a>
                            <a href="{{ route('reservas.index') }}" class="btn btn-outline-primary">
                                <i class="fas fa-list me-2"></i>Minhas Reservas
                            </a>
                            <a href="{{ route('salas.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-door-open me-2"></i>Ver Salas
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Minhas Reservas Recentes -->
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-history me-2"></i>Minhas Reservas Recentes
                        </h5>
                        <a href="{{ route('reservas.index') }}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-list me-1"></i> Ver Todas
                        </a>
                    </div>
                    <div class="card-body">
                        @if($minhasReservas->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Sala</th>
                                            <th>Data/Hora</th>
                                            <th>Status</th>
                                            <th>Motivo</th>
                                            <th>Ações</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($minhasReservas as $reserva)
                                        <tr class="{{ $reserva->data_inicio->isToday() ? 'table-warning' : '' }}">
                                            <td>
                                                <strong>{{ $reserva->sala->nome }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    <i class="fas fa-users"></i> 
                                                    {{ $reserva->sala->capacidade }} lugares
                                                </small>
                                            </td>
                                            <td>
                                                <strong>{{ $reserva->data_inicio->format('d/m/Y') }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    {{ $reserva->data_inicio->format('H:i') }} - {{ $reserva->data_fim->format('H:i') }}
                                                </small>
                                                <br>
                                                <span class="badge bg-{{ $reserva->data_inicio->isPast() ? 'secondary' : 'primary' }}">
                                                    {{ $reserva->data_inicio->isPast() ? 'Realizada' : 'Futura' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{ $reserva->status === 'confirmada' ? 'success' : ($reserva->status === 'pendente' ? 'warning' : 'danger') }}">
                                                    {{ ucfirst($reserva->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <span title="{{ $reserva->motivo }}">
                                                    {{ Str::limit($reserva->motivo, 40) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="{{ route('reservas.show', $reserva) }}" 
                                                       class="btn btn-outline-info" 
                                                       title="Ver detalhes">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    @if($reserva->data_inicio->isFuture() && $reserva->status === 'confirmada')
                                                    <a href="{{ route('reservas.edit', $reserva) }}" 
                                                       class="btn btn-outline-warning"
                                                       title="Editar reserva">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('reservas.destroy', $reserva) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="btn btn-outline-danger"
                                                                title="Cancelar reserva"
                                                                onclick="return confirm('Tem certeza que deseja cancelar esta reserva?')">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                                <h5 class="text-muted">Nenhuma reserva encontrada</h5>
                                <p class="text-muted">Você ainda não fez nenhuma reserva.</p>
                                <a href="{{ route('reservas.create') }}" class="btn btn-primary me-2">
                                    <i class="fas fa-plus me-1"></i> Fazer Primeira Reserva
                                </a>
                                <a href="{{ route('disponibilidade') }}" class="btn btn-outline-success">
                                    <i class="fas fa-search me-1"></i> Ver Disponibilidade
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Próximas Reservas -->
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-clock me-2"></i>Próximas Reservas
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($proximasReservasList->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($proximasReservasList as $reserva)
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $reserva->sala->nome }}</h6>
                                        <small class="text-muted">{{ $reserva->data_inicio->format('d/m') }}</small>
                                    </div>
                                    <p class="mb-1">
                                        <small>{{ $reserva->data_inicio->format('H:i') }} - {{ $reserva->data_fim->format('H:i') }}</small>
                                    </p>
                                    <small class="text-muted">{{ Str::limit($reserva->motivo, 30) }}</small>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-3">
                                <i class="fas fa-calendar-plus fa-2x text-muted mb-2"></i>
                                <p class="text-muted mb-0">Nenhuma reserva futura</p>
                                <a href="{{ route('reservas.create') }}" class="btn btn-sm btn-primary mt-2">
                                    Fazer Reserva
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Salas Disponíveis Hoje -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-door-open me-2"></i>Salas Disponíveis Hoje
                        </h5>
                    </div>
                    <div class="card-body">
                        @php
                            $salasDisponiveis = App\Models\Sala::where('ativo', true)
                                ->whereDoesntHave('reservas', function($query) {
                                    $query->whereDate('data_inicio', today())
                                          ->where('status', 'confirmada');
                                })
                                ->take(5)
                                ->get();
                        @endphp
                        
                        @if($salasDisponiveis->count() > 0)
                            <div class="list-group list-group-flush">
                                @foreach($salasDisponiveis as $sala)
                                <div class="list-group-item">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h6 class="mb-1">{{ $sala->nome }}</h6>
                                        <span class="badge bg-success">Disponível</span>
                                    </div>
                                    <p class="mb-1">
                                        <small class="text-muted">
                                            <i class="fas fa-users"></i> {{ $sala->capacidade }} lugares
                                        </small>
                                    </p>
                                    <a href="{{ route('reservas.create') }}?sala_id={{ $sala->id }}&data={{ today()->format('Y-m-d') }}" 
                                       class="btn btn-sm btn-outline-primary mt-1">
                                        Reservar
                                    </a>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted text-center mb-0">Todas as salas estão ocupadas hoje</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>