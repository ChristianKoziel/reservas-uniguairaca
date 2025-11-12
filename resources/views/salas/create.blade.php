<x-app-layout>
    <x-slot name="header">
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Cadastrar Nova Sala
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
                        <form method="POST" action="{{ route('salas.store') }}">
                            @csrf

                            <div class="row mb-3">
                                <label for="nome" class="col-md-4 col-form-label text-md-end">Nome da Sala *</label>
                                <div class="col-md-6">
                                    <input id="nome" type="text" 
                                           class="form-control @error('nome') is-invalid @enderror" 
                                           name="nome" value="{{ old('nome') }}" 
                                           required autofocus placeholder="Ex: Auditório 1, Sala de Informática">
                                    @error('nome')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="capacidade" class="col-md-4 col-form-label text-md-end">Capacidade *</label>
                                <div class="col-md-6">
                                    <input id="capacidade" type="number" 
                                           class="form-control @error('capacidade') is-invalid @enderror" 
                                           name="capacidade" value="{{ old('capacidade') }}" 
                                           required min="1" placeholder="Número de pessoas">
                                    @error('capacidade')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label for="descricao" class="col-md-4 col-form-label text-md-end">Descrição</label>
                                <div class="col-md-6">
                                    <textarea id="descricao" 
                                              class="form-control @error('descricao') is-invalid @enderror" 
                                              name="descricao" rows="3" 
                                              placeholder="Descrição opcional da sala">{{ old('descricao') }}</textarea>
                                    @error('descricao')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="row mb-0">
                                <div class="col-md-6 offset-md-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Cadastrar Sala
                                    </button>
                                    <a href="{{ route('salas.index') }}" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancelar
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>