<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-calendar-alt me-2"></i>Calendário de Salas
            </h2>
            <a href="{{ route('reservas.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Nova Reserva
            </a>
        </div>
    </x-slot>

    <div class="container-fluid">
        <!-- Formulário de Consulta -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-calendar-day me-2"></i>Selecione o Dia para Visualizar
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('disponibilidade.post') }}">
                    @csrf
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <label for="data" class="form-label">Data:</label>
                            <input type="date" class="form-control" id="data" name="data" 
                                   value="{{ $dataSelecionada ?? date('Y-m-d') }}" required
                                   min="{{ date('Y-m-d') }}"
                                   max="{{ date('Y-m-d', strtotime('+3 months')) }}">
                        </div>
                        <div class="col-md-8">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-eye me-1"></i> Visualizar Calendário
                            </button>
                            <a href="{{ route('disponibilidade') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-calendar-day me-1"></i> Hoje
                            </a>
                            <a href="{{ route('reservas.create') }}" class="btn btn-success">
                                <i class="fas fa-plus me-1"></i> Reserva Rápida
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Calendário Visual -->
        @isset($salas)
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="fas fa-chart-bar me-2"></i>Disponibilidade para: 
                    <strong>{{ \Carbon\Carbon::parse($dataSelecionada)->format('d/m/Y') }}</strong>
                    ({{ \Carbon\Carbon::parse($dataSelecionada)->translatedFormat('l') }})
                </h5>
            </div>
            <div class="card-body">
                @if($salas->count() > 0)
                    @foreach($salas as $sala)
                    <div class="sala-calendario mb-5">
                        <!-- Cabeçalho da Sala -->
                        <div class="d-flex justify-content-between align-items-center mb-3 p-3 bg-light rounded">
                            <div>
                                <h5 class="mb-1">
                                    <i class="fas fa-door-open me-2"></i>{{ $sala->nome }}
                                </h5>
                                <p class="text-muted mb-0">
                                    <i class="fas fa-users me-1"></i>Capacidade: {{ $sala->capacidade }} pessoas
                                    @if($sala->descricao)
                                    • {{ $sala->descricao }}
                                    @endif
                                </p>
                            </div>
                            <div>
                                <a href="{{ route('reservas.create') }}?sala_id={{ $sala->id }}&data={{ $dataSelecionada }}" 
                                   class="btn btn-success btn-sm">
                                    <i class="fas fa-calendar-plus me-1"></i> Reservar Esta Sala
                                </a>
                            </div>
                        </div>

                        <!-- Timeline da Sala -->
                        <div class="timeline-sala">
                            @php
                                $reservasDoDia = $sala->reservas()
                                    ->where('status', 'confirmada')
                                    ->whereDate('data_inicio', '<=', $dataSelecionada)
                                    ->whereDate('data_fim', '>=', $dataSelecionada)
                                    ->orderBy('data_inicio')
                                    ->get();
                                
                                // Criar slots de horário
                                $horarios = [];
                                for ($hora = 7; $hora <= 22; $hora++) {
                                    $horarios[] = [
                                        'inicio' => $hora . ':00',
                                        'fim' => ($hora + 1) . ':00',
                                        'periodo' => $hora < 12 ? 'manhã' : ($hora < 18 ? 'tarde' : 'noite')
                                    ];
                                }
                            @endphp

                            <!-- Períodos do Dia -->
                            @foreach(['manhã' => '🌅 Manhã (07:00-12:00)', 'tarde' => '☀️ Tarde (12:00-18:00)', 'noite' => '🌙 Noite (18:00-23:00)'] as $periodoKey => $periodoLabel)
                            <div class="periodo-dia mb-4">
                                <h6 class="text-muted mb-3">{{ $periodoLabel }}</h6>
                                
                                <div class="timeline-horarios">
                                    @foreach($horarios as $horario)
                                        @if($horario['periodo'] === $periodoKey)
                                        @php
                                            $reservaNoHorario = $reservasDoDia->first(function($reserva) use ($horario) {
                                                $inicioReserva = $reserva->data_inicio->format('H:i');
                                                $fimReserva = $reserva->data_fim->format('H:i');
                                                return $inicioReserva < $horario['fim'] && $fimReserva > $horario['inicio'];
                                            });
                                        @endphp
                                        
                                        <div class="slot-horario {{ $reservaNoHorario ? 'ocupado' : 'livre' }}"
                                             data-bs-toggle="{{ $reservaNoHorario ? 'tooltip' : '' }}"
                                             title="{{ $reservaNoHorario ? $reservaNoHorario->user->name . ' - ' . $reservaNoHorario->motivo : 'Horário livre' }}">
                                            <div class="slot-content">
                                                @if($reservaNoHorario)
                                                    <div class="reserva-info">
                                                        <small class="horario">{{ $reservaNoHorario->data_inicio->format('H:i') }}-{{ $reservaNoHorario->data_fim->format('H:i') }}</small>
                                                        <small class="professor">{{ $reservaNoHorario->user->name }}</small>
                                                    </div>
                                                    <span class="status-badge ocupado">
                                                        <i class="fas fa-lock"></i>
                                                    </span>
                                                @else
                                                    <div class="livre-info">
                                                        <small class="horario">{{ $horario['inicio'] }}-{{ $horario['fim'] }}</small>
                                                        <small class="disponivel">Livre</small>
                                                    </div>
                                                    <a href="{{ route('reservas.create') }}?sala_id={{ $sala->id }}&data={{ $dataSelecionada }}&hora_inicio={{ $horario['inicio'] }}&hora_fim={{ $horario['fim'] }}" 
                                                       class="status-badge livre">
                                                        <i class="fas fa-plus"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Estatísticas da Sala -->
                        <div class="sala-stats mt-3">
                            @php
                                $totalHorarios = count($horarios);
                                $horariosOcupados = 0;
                                foreach ($horarios as $horario) {
                                    foreach ($reservasDoDia as $reserva) {
                                        $inicioReserva = $reserva->data_inicio->format('H:i');
                                        $fimReserva = $reserva->data_fim->format('H:i');
                                        if ($inicioReserva < $horario['fim'] && $fimReserva > $horario['inicio']) {
                                            $horariosOcupados++;
                                            break;
                                        }
                                    }
                                }
                                $percentualOcupacao = $totalHorarios > 0 ? round(($horariosOcupados / $totalHorarios) * 100) : 0;
                            @endphp
                            
                            <div class="progress mb-2" style="height: 10px;">
                                <div class="progress-bar bg-success" role="progressbar" 
                                     style="width: {{ 100 - $percentualOcupacao }}%"
                                     title="{{ 100 - $percentualOcupacao }}% livre">
                                </div>
                                <div class="progress-bar bg-danger" role="progressbar" 
                                     style="width: {{ $percentualOcupacao }}%"
                                     title="{{ $percentualOcupacao }}% ocupado">
                                </div>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-chart-pie me-1"></i>
                                Ocupação do dia: <strong>{{ $percentualOcupacao }}%</strong> 
                                ({{ $horariosOcupados }} de {{ $totalHorarios }} horários)
                            </small>
                        </div>
                    </div>
                    <hr class="my-4">
                    @endforeach
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-door-closed fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Nenhuma sala cadastrada</h5>
                        <p class="text-muted">Não há salas disponíveis para consulta.</p>
                        @auth
                            @if(Auth::user()->isAdmin())
                            <a href="{{ route('salas.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Cadastrar Primeira Sala
                            </a>
                            @endif
                        @endauth
                    </div>
                @endif
            </div>
        </div>
        @endisset
    </div>

    <style>
    .timeline-horarios {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
        gap: 8px;
        margin-bottom: 15px;
    }
    
    .slot-horario {
        border: 2px solid #dee2e6;
        border-radius: 8px;
        padding: 8px;
        transition: all 0.3s ease;
        min-height: 70px;
        display: flex;
        align-items: center;
    }
    
    .slot-horario.livre {
        background-color: #d1e7dd;
        border-color: #badbcc;
    }
    
    .slot-horario.ocupado {
        background-color: #f8d7da;
        border-color: #f1aeb5;
    }
    
    .slot-horario:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .slot-content {
        width: 100%;
        text-align: center;
    }
    
    .reserva-info .horario,
    .livre-info .horario {
        font-weight: bold;
        display: block;
        font-size: 0.8em;
    }
    
    .reserva-info .professor,
    .livre-info .disponivel {
        font-size: 0.75em;
        display: block;
    }
    
    .status-badge {
        position: absolute;
        top: 5px;
        right: 5px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7em;
    }
    
    .status-badge.ocupado {
        background-color: #dc3545;
        color: white;
    }
    
    .status-badge.livre {
        background-color: #198754;
        color: white;
        text-decoration: none;
    }
    
    .periodo-dia {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        border-left: 4px solid #6c757d;
    }
    
    .sala-calendario {
        position: relative;
    }
    </style>

    <script>
    // Inicializar tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
    </script>
</x-app-layout>