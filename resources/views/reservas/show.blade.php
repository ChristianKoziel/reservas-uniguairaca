<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-eye me-2"></i>Detalhes da Reserva
            </h2>
            <a href="{{ route('reservas.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Voltar
            </a>
        </div>
    </x-slot>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-calendar-check me-2"></i>Informações da Reserva
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Sala:</div>
                            <div class="col-md-8">
                                <span class="badge bg-primary fs-6">{{ $reserva->sala->nome }}</span>
                                <small class="text-muted d-block mt-1">
                                    <i class="fas fa-users"></i> Capacidade: {{ $reserva->sala->capacidade }} pessoas
                                </small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Professor:</div>
                            <div class="col-md-8">{{ $reserva->user->name }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Data e Hora:</div>
                            <div class="col-md-8">
                                <strong>{{ $reserva->data_inicio->format('d/m/Y') }}</strong><br>
                                <span class="text-muted">
                                    Das {{ $reserva->data_inicio->format('H:i') }} às {{ $reserva->data_fim->format('H:i') }}
                                </span><br>
                                <span class="badge bg-{{ $reserva->data_inicio->isPast() ? 'secondary' : 'primary' }} mt-1">
                                    {{ $reserva->data_inicio->isPast() ? 'Realizada' : 'Agendada' }}
                                </span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Duração:</div>
                            <div class="col-md-8">
                                {{ $reserva->data_inicio->diffInHours($reserva->data_fim) }} hora(s)
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Status:</div>
                            <div class="col-md-8">
                                <span class="badge bg-{{ $reserva->status === 'confirmada' ? 'success' : ($reserva->status === 'pendente' ? 'warning' : 'danger') }} fs-6">
                                    {{ ucfirst($reserva->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Motivo:</div>
                            <div class="col-md-8">
                                <div class="border rounded p-3 bg-light">
                                    {{ $reserva->motivo }}
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Data da Reserva:</div>
                            <div class="col-md-8">
                                {{ $reserva->created_at->format('d/m/Y H:i') }}
                            </div>
                        </div>

                        @if($reserva->updated_at->ne($reserva->created_at))
                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Última Atualização:</div>
                            <div class="col-md-8">
                                {{ $reserva->updated_at->format('d/m/Y H:i') }}
                            </div>
                        </div>
                        @endif

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="{{ route('reservas.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left me-1"></i> Voltar para Minhas Reservas
                                    </a>
                                    
                                    @if($reserva->data_inicio->isFuture() && $reserva->status === 'confirmada')
                                        @can('update', $reserva)
                                        <a href="{{ route('reservas.edit', $reserva) }}" class="btn btn-warning">
                                            <i class="fas fa-edit me-1"></i> Editar Reserva
                                        </a>
                                        @endcan
                                        
                                        @can('delete', $reserva)
                                        <form action="{{ route('reservas.destroy', $reserva) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" 
                                                    onclick="return confirm('Tem certeza que deseja cancelar esta reserva?')">
                                                <i class="fas fa-times me-1"></i> Cancelar Reserva
                                            </button>
                                        </form>
                                        @endcan
                                    @endif

                                    <a href="{{ route('reservas.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i> Nova Reserva
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Informações da Sala -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-door-open me-2"></i>Informações da Sala
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Nome:</strong> {{ $reserva->sala->nome }}<br>
                                <strong>Capacidade:</strong> {{ $reserva->sala->capacidade }} pessoas
                            </div>
                            <div class="col-md-6">
                                @if($reserva->sala->descricao)
                                <strong>Descrição:</strong><br>
                                <p class="mb-0">{{ $reserva->sala->descricao }}</p>
                                @endif
                            </div>
                        </div>
                        <div class="mt-3">
                            <a href="{{ route('salas.show', $reserva->sala) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-info-circle me-1"></i> Ver Detalhes da Sala
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>