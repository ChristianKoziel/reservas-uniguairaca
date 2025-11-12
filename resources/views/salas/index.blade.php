<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Salas e Auditórios
            </h2>
            @auth
                @if(Auth::user()->isAdmin())
                <a href="{{ route('salas.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Nova Sala
                </a>
                @endif
            @endauth
        </div>
    </x-slot>

    <div class="container-fluid">
        <div class="row">
            @foreach($salas as $sala)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $sala->nome }}</h5>
                        <p class="card-text">
                            <i class="fas fa-users text-muted"></i>
                            Capacidade: {{ $sala->capacidade }} pessoas
                        </p>
                        @if($sala->descricao)
                        <p class="card-text">{{ $sala->descricao }}</p>
                        @endif
                        
                        <div class="mt-3">
                            <span class="badge bg-{{ $sala->reservasAtivas()->count() > 0 ? 'warning' : 'success' }}">
                                {{ $sala->reservasAtivas()->count() }} reserva(s) ativa(s)
                            </span>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('salas.show', $sala) }}" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye"></i> Detalhes
                            </a>
                            @auth
                                @if(Auth::user()->isAdmin())
                                <div>
                                    <a href="{{ route('salas.edit', $sala) }}" class="btn btn-outline-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('salas.destroy', $sala) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm" 
                                                onclick="return confirm('Tem certeza que deseja desativar esta sala?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @if($salas->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-door-closed fa-3x text-muted mb-3"></i>
            <p class="text-muted">Nenhuma sala cadastrada.</p>
            @auth
                @if(Auth::user()->isAdmin())
                <a href="{{ route('salas.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Cadastrar Primeira Sala
                </a>
                @endif
            @endauth
        </div>
        @endif
    </div>
</x-app-layout>