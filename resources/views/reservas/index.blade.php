<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Minhas Reservas
            </h2>
            <div>
                <a href="{{ route('disponibilidade') }}" class="btn btn-outline-success me-2">
                    <i class="fas fa-search"></i> Ver Disponibilidade
                </a>
                <a href="{{ route('reservas.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nova Reserva
                </a>
            </div>
        </div>
    </x-slot>

    <div class="container-fluid">
        @if($reservas->count() > 0)
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Sala</th>
                                    <th>Data/Hora</th>
                                    <th>Duração</th>
                                    <th>Status</th>
                                    <th>Motivo</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reservas as $reserva)
                                <tr>
                                    <td>{{ $reserva->sala->nome }}</td>
                                    <td>
                                        <strong>{{ $reserva->data_inicio->format('d/m/Y') }}</strong><br>
                                        {{ $reserva->data_inicio->format('H:i') }} - {{ $reserva->data_fim->format('H:i') }}
                                    </td>
                                    <td>
                                        {{ $reserva->data_inicio->diffInHours($reserva->data_fim) }} hora(s)
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $reserva->status === 'confirmada' ? 'success' : 'warning' }}">
                                            {{ ucfirst($reserva->status) }}
                                        </span>
                                    </td>
                                    <td>{{ Str::limit($reserva->motivo, 60) }}</td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('reservas.show', $reserva) }}" class="btn btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($reserva->data_inicio->isFuture())
                                            <a href="{{ route('reservas.edit', $reserva) }}" class="btn btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('reservas.destroy', $reserva) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" 
                                                        onclick="return confirm('Tem certeza que deseja cancelar esta reserva?')">
                                                    <i class="fas fa-trash"></i>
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
                </div>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                <p class="text-muted">Você ainda não fez nenhuma reserva.</p>
                <div class="mt-4">
                    <a href="{{ route('reservas.create') }}" class="btn btn-primary me-2">
                        <i class="fas fa-plus"></i> Fazer Primeira Reserva
                    </a>
                    <a href="{{ route('reservas.disponibilidade') }}" class="btn btn-outline-success">
                        <i class="fas fa-search"></i> Ver Disponibilidade
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>