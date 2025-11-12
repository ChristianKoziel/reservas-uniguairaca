<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label">
                <i class="fas fa-user me-2" style="color: #2b77b9;"></i>
                Nome Completo
            </label>
            <input id="name" class="form-control" type="text" name="name" 
                   value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="Seu nome completo">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label">
                <i class="fas fa-envelope me-2" style="color: #2b77b9;"></i>
                E-mail Institucional
            </label>
            <input id="email" class="form-control" type="email" name="email" 
                   value="{{ old('email') }}" required autocomplete="username"
                   placeholder="seu.email@uniguairaca.edu.br">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">
                <i class="fas fa-lock me-2" style="color: #2b77b9;"></i>
                Senha
            </label>
            <input id="password" class="form-control" type="password" name="password" 
                   required autocomplete="new-password"
                   placeholder="Mínimo 8 caracteres">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mb-3">
            <label for="password_confirmation" class="form-label">
                <i class="fas fa-lock me-2" style="color: #2b77b9;"></i>
                Confirmar Senha
            </label>
            <input id="password_confirmation" class="form-control" type="password" 
                   name="password_confirmation" required autocomplete="new-password"
                   placeholder="Digite a senha novamente">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-lg py-2" style="background-color: #2b77b9; border-color: #2b77b9; color: white;">
                <i class="fas fa-user-plus me-2"></i>
                Solicitar Acesso
            </button>
        </div>

        <div class="text-center mt-4">
            <small class="text-muted">
                Já tem conta? 
                <a class="text-decoration-none" href="{{ route('login') }}" style="color: #2b77b9;">
                    Fazer login
                </a>
            </small>
        </div>
    </form>

    <!-- Aviso -->
    <div class="mt-4 pt-3 border-top">
        <div class="alert alert-info border-0" style="background-color: #e8f2fc; border-left: 4px solid #2b77b9;">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1" style="color: #2b77b9;"></i>
                <strong>Atenção:</strong> Este sistema é exclusivo para professores da UniGuairacá. 
                Seu acesso será validado pela administração.
            </small>
        </div>
    </div>
</x-guest-layout>