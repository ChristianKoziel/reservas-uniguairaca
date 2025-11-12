<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Nova Reserva
        </h2>
    </x-slot>

    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('reservas.store') }}">
                            @csrf

                            <div class="row mb-3">
                                <label for="sala_id" class="col-md-4 col-form-label text-md-end">Sala</label>
                                <div class="col-md-6">
                                    <select id="sala_id" class="form-select @error('sala_id') is-invalid @enderror" name="sala_id" required>
                                        <option value="">Selecione uma sala...</option>
                                        @foreach($salas as $sala)
                                        <option value="{{ $sala->id }}" 
                                                {{ old('sala_id', request('sala_id')) == $sala->id ? 'selected' : '' }}>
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
                                <label for="data_inicio" class="col-md-4 col-form-label text-md-end">Data e Hora de Início</label>
                                <div class="col-md-6">
                                    <input id="data_inicio" type="datetime-local" 
                                           class="form-control @error('data_inicio') is-invalid @enderror" 
                                           name="data_inicio" 
                                           value="{{ old('data_inicio', request('data') ? request('data') . 'T08:00' : '') }}" 
                                           required>
                                    @error('data_inicio')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="data_fim" class="col-md-4 col-form-label text-md-end">Data e Hora de Término</label>
                                <div class="col-md-6">
                                    <input id="data_fim" type="datetime-local" 
                                           class="form-control @error('data_fim') is-invalid @enderror" 
                                           name="data_fim" 
                                           value="{{ old('data_fim', request('data') ? request('data') . 'T09:00' : '') }}" 
                                           required>
                                    @error('data_fim')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="motivo" class="col-md-4 col-form-label text-md-end">Motivo da Reserva</label>
                                <div class="col-md-6">
                                    <textarea id="motivo" class="form-control @error('motivo') is-invalid @enderror" 
                                              name="motivo" rows="4" required>{{ old('motivo') }}</textarea>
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

                            <div class="row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Fazer Reserva
                                    </button>
                                    <a href="{{ route('reservas.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-arrow-left"></i> Cancelar
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Validação básica de datas
        document.addEventListener('DOMContentLoaded', function() {
            const dataInicio = document.getElementById('data_inicio');
            const dataFim = document.getElementById('data_fim');

            dataInicio.addEventListener('change', function() {
                const inicio = new Date(this.value);
                const fim = new Date(dataFim.value);
                
                if (fim <= inicio) {
                    // Adiciona 1 hora à data de início
                    inicio.setHours(inicio.getHours() + 1);
                    dataFim.value = inicio.toISOString().slice(0, 16);
                }
            });
        });
    </script>
</x-app-layout>