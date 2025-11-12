<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div class="mb-3">
            <label for="email" class="form-label">
                <i class="fas fa-envelope me-2" style="color: #2b77b9;"></i>
                E-mail Institucional
            </label>
            <input id="email" class="form-control" type="email" name="email" 
                   value="{{ old('email') }}" required autofocus autocomplete="username"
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
                   required autocomplete="current-password"
                   placeholder="Sua senha">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="mb-3 form-check">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label for="remember_me" class="form-check-label">
                <small>Manter conectado</small>
            </label>
        </div>

        <div class="d-grid gap-2">
            <button type="submit" class="btn btn-lg py-2" style="background-color: #2b77b9; border-color: #2b77b9; color: white;">
                <i class="fas fa-sign-in-alt me-2"></i>
                Entrar no Sistema
            </button>
        </div>

        <div class="text-center mt-4">
            @if (Route::has('password.request'))
                <a class="text-decoration-none" href="{{ route('password.request') }}" style="color: #2b77b9;">
                    <small><i class="fas fa-key me-1"></i> Esqueceu sua senha?</small>
                </a>
            @endif
            
            @if (Route::has('register'))
                <div class="mt-2">
                    <small class="text-muted">
                        Não tem conta? 
                        <a class="text-decoration-none" href="{{ route('register') }}" style="color: #2b77b9;">
                            Solicitar acesso
                        </a>
                    </small>
                </div>
            @endif
        </div>
    </form>
</x-guest-layout>