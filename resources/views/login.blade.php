<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Inventario</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .login-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(255, 255, 255, 0.1);
        }

        .login-header {
            background-color: #ffffffff;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            color: rgb(0, 0, 0);
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            padding: 20px;
            text-align: center;
        }

        .login-btn {
            background-color: #0d6efd;
            border: none;
        }

        .login-btn:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>

<!-- Contenedor principal de la página de Login centrado vertical y horizontalmente -->
<body class="d-flex align-items-center justify-content-center" style="height: 100vh;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-xl-6">
                <!-- Tarjeta de Login que contiene la cabecera (logo) y el cuerpo (formulario) -->
                <div class="card login-card">
                    <div class="login-header">
                        <img src="{{ asset('img/logo.png') }}" alt="Logo" width="200" class="mb-2 bg-white rounded p-1">
                        <h4 class="mb-0">Acceso al Sistema</h4>
                    </div>
                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li><small>{{ $error }}</small></li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        <!-- Formulario de autenticación. Envía las credenciales por POST a la ruta de validación -->
                        <form method="POST" action="{{ route('login.post') }}">
                            @csrf
                            <div class="mb-3">
                                <label for="email" class="form-label text-muted fw-bold"><small>Correo
                                        Electrónico</small></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                    <input type="email" class="form-control" id="email" name="email"
                                        placeholder="Correo de empresa" required autofocus>
                                </div>
                                <div class="mb-4">
                                    <label for="password"
                                        class="form-label text-muted fw-bold"><small>Contraseña</small></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                        <input type="password" class="form-control" id="password" name="password"
                                            required placeholder="Contraseña">
                                    </div>
                                </div>
                                <div class="mb-3 form-check">
                                    <input type="checkbox" class="form-check-input" id="remember" name="remember">
                                    <label class="form-check-label text-muted" for="remember"><small>Recordar
                                            sesión</small></label>
                                </div>
                                <button type="submit" class="btn login-btn btn-primary w-100 py-2 fw-bold">Entrar <i
                                        class="bi bi-box-arrow-in-right ms-1"></i></button>
                        </form>
                    </div>
                </div>
                <div class="text-center mt-3 text-muted">
                    <small>&copy; {{ date('Y') }} Empresa Universal</small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>