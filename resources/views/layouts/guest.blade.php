<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Reservas UniGuairacá') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .bg-uniguairaca {
            background: linear-gradient(135deg, #2b77b9 0%, #1e5a8a 100%) !important;
            min-height: 100vh;
        }
        
        .btn-uniguairaca {
            background-color: #2b77b9;
            border-color: #2b77b9;
            color: white;
        }
        
        .btn-uniguairaca:hover {
            background-color: #1e5a8a;
            border-color: #1e5a8a;
            color: white;
        }
        
        .text-uniguairaca {
            color: #2b77b9 !important;
        }
        
        .login-card {
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: none;
            border-radius: 15px;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="bg-uniguairaca d-flex align-items-center">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <!-- Logo e Título -->
                    <div class="text-center mb-5">
                        <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center p-4 mb-3">
                            <i class="fas fa-graduation-cap fa-3x" style="color: #2b77b9;"></i>
                        </div>
                        <h1 class="h2 text-white mb-2">
                            <strong>UniGuairacá</strong>
                        </h1>
                        <p class="text-white-50 lead">
                            Sistema de Reservas de Salas
                        </p>
                    </div>

                    <!-- Card de Login -->
                    <div class="card login-card">
                        <div class="card-body p-5">
                            <!-- Cabeçalho do Card -->
                            <div class="text-center mb-4">
                                {{-- <div class="bg-uniguairaca rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                                     style="width: 70px; height: 70px;">
                                    <i class="fas fa-door-open fa-2x text-white"></i>
                                </div> --}}
                                <h2 class="h4 text-gray-900 mb-1">
                                    {{ $header ?? 'Acesso ao Sistema' }}
                                </h2>
                                <p class="text-muted mb-0">
                                    {{ $subheader ?? 'Entre com suas credenciais' }}
                                </p>
                            </div>

                            <!-- Conteúdo -->
                            {{ $slot }}

                            <!-- Footer do Card -->
                            @if(isset($footer))
                            <div class="mt-4 pt-3 border-top">
                                {{ $footer }}
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Footer Institucional -->
                    <div class="text-center mt-4">
                        <p class="text-white mb-1">
                            <small>
                                <i class="fas fa-university me-1"></i>
                                Centro Universitário UniGuairacá
                            </small>
                        </p>
                        <p class="text-white-50 mb-0">
                            <small>
                                {{ now()->translatedFormat('l, d \\d\\e F \\d\\e Y') }}
                            </small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>