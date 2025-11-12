<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                <i class="fas fa-edit me-2"></i>Editar Reserva
            </h2>
            <a href="{{ route('reservas.show', $reserva) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Voltar
            </a>
        </div>
    </x-slot>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('reservas.update', $reserva) }}">
                            @csrf
                            @method('PUT')

                            <div class="row mb-3">
                                <label for="sala_id" class="col-md-4 col-form-label text-md-end">Sala *</label>
                                <div class="col-md-6">
                                    <select id="sala_id" class="form-select @error('sala_id') is-invalid @enderror" name="sala_id" required>
                                        <option value="">Selecione uma sala...</option>
                                        @foreach($salas as $sala)
                                        <option value="{{ $sala->id }}" 
                                                {{ old('sala_id', $reserva->sala_id) == $sala->id ? 'selected' : '' }}>
                                            {{ $sala->nome }} (Capacidade: {{ $sala->capacidade }})
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('sala_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="data_inicio" class="col-md-4 col-form-label text-md-end">Data e Hora de Início *</label>
                                <div class="col-md-6">
                                    <input id="data_inicio" type="datetime-local" 
                                           class="form-control @error('data_inicio') is-invalid @enderror" 
                                           name="data_inicio" 
                                           value="{{ old('data_inicio', $reserva->data_inicio->format('Y-m-d\TH:i')) }}" 
                                           required>
                                    @error('data_inicio')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Data e hora de início da reserva
                                    </small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="data_fim" class="col-md-4 col-form-label text-md-end">Data e Hora de Término *</label>
                                <div class="col-md-6">
                                    <input id="data_fim" type="datetime-local" 
                                           class="form-control @error('data_fim') is-invalid @enderror" 
                                           name="data_fim" 
                                           value="{{ old('data_fim', $reserva->data_fim->format('Y-m-d\TH:i')) }}" 
                                           required>
                                    @error('data_fim')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Data e hora de término da reserva
                                    </small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="motivo" class="col-md-4 col-form-label text-md-end">Motivo da Reserva *</label>
                                <div class="col-md-6">
                                    <textarea id="motivo" class="form-control @error('motivo') is-invalid @enderror" 
                                              name="motivo" rows="4" required>{{ old('motivo', $reserva->motivo) }}</textarea>
                                    @error('motivo')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <small class="form-text text-muted">
                                        Descreva o propósito da reserva (aula, reunião, palestra, etc.)
                                    </small>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6 offset-md-4">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <strong>Informação:</strong> Você só pode editar reservas futuras.
                                    </div>
                                </div>
                            </div>

                            <div class="row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i> Atualizar Reserva
                                    </button>
                                    <a href="{{ route('reservas.show', $reserva) }}" class="btn btn-secondary">
                                        <i class="fas fa-times me-1"></i> Cancelar
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Informações Atuais -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            <i class="fas fa-info-circle me-2"></i>Informações Atuais da Reserva
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Sala:</strong> {{ $reserva->sala->nome }}<br>
                                <strong>Data/Hora:</strong> {{ $reserva->data_inicio->format('d/m/Y H:i') }} - {{ $reserva->data_fim->format('H:i') }}<br>
                                <strong>Status:</strong> 
                                <span class="badge bg-{{ $reserva->status === 'confirmada' ? 'success' : 'warning' }}">
                                    {{ ucfirst($reserva->status) }}
                                </span>
                            </div>
                            <div class="col-md-6">
                                <strong>Motivo:</strong><br>
                                <p class="mb-0">{{ $reserva->motivo }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dataInicio = document.getElementById('data_inicio');
            const dataFim = document.getElementById('data_fim');

            dataInicio.addEventListener('change', function() {
                const inicio = new Date(this.value);
                const fim = new Date(dataFim.value);
                
                if (fim <= inicio) {
                    inicio.setHours(inicio.getHours() + 1);
                    dataFim.value = inicio.toISOString().slice(0, 16);
                }
            });
        });
    </script>
</x-app-layout>