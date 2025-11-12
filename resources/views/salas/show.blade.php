<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detalhes da Sala: {{ $sala->nome }}
            </h2>
            <a href="{{ route('salas.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>
    </x-slot>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Nome:</div>
                            <div class="col-md-8">{{ $sala->nome }}</div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Capacidade:</div>
                            <div class="col-md-8">
                                <i class="fas fa-users text-muted"></i>
                                {{ $sala->capacidade }} pessoas
                            </div>
                        </div>

                        @if($sala->descricao)
                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Descrição:</div>
                            <div class="col-md-8">{{ $sala->descricao }}</div>
                        </div>
                        @endif

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Status:</div>
                            <div class="col-md-8">
                                <span class="badge bg-{{ $sala->ativo ? 'success' : 'danger' }}">
                                    {{ $sala->ativo ? 'Ativa' : 'Inativa' }}
                                </span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-4 fw-bold">Reservas Ativas:</div>
                            <div class="col-md-8">
                                <span class="badge bg-info">
                                    {{ $sala->reservasAtivas()->count() }} reserva(s)
                                </span>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-12">
                                @auth
                                    @if(Auth::user()->isAdmin())
                                    <div class="btn-group">
                                        <a href="{{ route('salas.edit', $sala) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        <form action="{{ route('salas.destroy', $sala) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger" 
                                                    onclick="return confirm('Tem certeza que deseja desativar esta sala?')">
                                                <i class="fas fa-trash"></i> Desativar
                                            </button>
                                        </form>
                                    </div>
                                    @endif
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Lista de Reservas da Sala -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-calendar-alt"></i> Reservas desta Sala
                        </h5>
                    </div>
                    <div class="card-body">
                        @if($reservas->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Professor</th>
                                            <th>Data/Hora</th>
                                            <th>Motivo</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($reservas as $reserva)
                                        <tr>
                                            <td>{{ $reserva->user->name }}</td>
                                            <td>
                                                {{ $reserva->data_inicio->format('d/m/Y H:i') }}<br>
                                                <small class="text-muted">até {{ $reserva->data_fim->format('H:i') }}</small>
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
                            <p class="text-muted text-center py-3">Nenhuma reserva encontrada para esta sala.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>