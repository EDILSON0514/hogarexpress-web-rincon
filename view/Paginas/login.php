<?php
require_once __DIR__ . '/../../modelo/auth.php';
if (usuario_actual()) {
    header('Location: /proyecto/view/Paginas/Articulos.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - HogarExpress</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #4a6fa5;
            --secondary-color: #ff7e5f;
            --accent-color: #6bbd99;
        }
        body {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            min-height: 100vh;
        }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .card-title { color: var(--primary-color); font-weight: 600; }
        .btn-login {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            color: white;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        .btn-login:hover { background-color: #e06b4d; border-color: #e06b4d; transform: translateY(-2px); }
        .form-check-input:checked { background-color: var(--secondary-color); border-color: var(--secondary-color); }
        .form-control:focus { border-color: var(--secondary-color); box-shadow: 0 0 0 0.25rem rgba(255, 126, 95, 0.25); }
        .login-icon { color: var(--secondary-color); font-size: 1.2rem; margin-right: 8px; }
    </style>
</head>
<body>
    <div class="container d-flex align-items-center justify-content-center min-vh-100">
        <div class="card shadow-lg p-4" style="width: 100%; max-width: 400px;">
            <div class="card-body">
                <h3 class="card-title text-center mb-4">
                    <i class="bi bi-box-seam login-icon"></i>Iniciar Sesión
                </h3>
                <div id="errorMsg" class="alert alert-danger d-none py-2" role="alert"></div>
                <form id="formLogin" method="POST" class="buscar">
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope login-icon"></i>Correo Electrónico
                        </label>
                        <input type="email" class="form-control" id="email" name="correo" placeholder="Ingresa tu correo" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock login-icon"></i>Contraseña
                        </label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Ingresa tu contraseña" required>
                    </div>
                    <div class="form-check mb-4">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Recordarme</label>
                    </div>
                    <div class="d-grid">
                        <button type="submit" id="btnLogin" class="btn btn-login btn-lg" name="buscar">
                            <i class="bi bi-box-arrow-in-right"></i> Iniciar Sesión
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const formLogin = document.getElementById('formLogin');
        const btnLogin = document.getElementById('btnLogin');
        const errorMsg = document.getElementById('errorMsg');

        formLogin.addEventListener('submit', async (e) => {
            e.preventDefault();
            errorMsg.classList.add('d-none');
            btnLogin.disabled = true;

            try {
                const res = await fetch('/proyecto/controlador/controlador_usuarios/controlador_usuarios.php', {
                    method: 'POST',
                    body: new FormData(formLogin)
                });             
                const data = await res.json().catch(() => ({}));

                if (!res.ok || !data.ok) {
                    errorMsg.textContent = data.error || 'No se pudo iniciar sesión';
                    errorMsg.classList.remove('d-none');
                    return;
                }
                window.location.href = '/proyecto/view/Paginas/Articulos.php';
            } catch {
                errorMsg.textContent = 'Error de conexión con el servidor';
                errorMsg.classList.remove('d-none');
            } finally {
                btnLogin.disabled = false;
            }
        });
    </script>
</body>
</html>