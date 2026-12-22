<?php
// ==========================================
// HOGAREXPRESS - CREACIÓN DE USUARIOS
// ==========================================

require_once __DIR__ . '/../../modelo/auth.php';

// Verificar que exista una sesión.
exigir_sesion_pagina();

// Permitir únicamente administradores.
if (!es_admin()) {
    http_response_code(403);
    exit('Acceso denegado. Solo los administradores pueden crear usuarios.');
}

// Obtener el nombre del administrador.
$usuario = usuario_actual();

$nombreAdministrador = htmlspecialchars(
    (string) ($usuario['nombre'] ?? 'Administrador'),
    ENT_QUOTES,
    'UTF-8'
);
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Administración de Usuarios - HogarExpress</title>

    <!-- BOOTSTRAP -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- ICONOS -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>

        /* COLORES ORIGINALES DE HOGAREXPRESS */

        :root {
            --primary-color: #4a6fa5;
            --secondary-color: #ff7e5f;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --accent-color: #6bbd99;
        }

        body {
            background-color: var(--light-color);
            font-family: Arial, sans-serif;
        }

        /* BARRA DE NAVEGACIÓN */

        .navbar {
            background-color: var(--primary-color) !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* LOGOTIPO ORIGINAL */

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: white !important;
        }

        .navbar-brand svg {
            width: 38px;
            height: 38px;
            display: block;
            border-radius: 9px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.18);
            flex-shrink: 0;
        }

        .brand-light {
            font-weight: 400;
            opacity: 0.92;
        }

        /* ENLACES DEL MENÚ */

        .nav-link {
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--secondary-color) !important;
            font-weight: 600;
        }

        /* TARJETA */

        .card {
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .card-header {
            background-color: var(--primary-color) !important;
            color: white;
            padding: 20px;
        }

        .card-header h4 {
            margin-bottom: 0;
            font-weight: 600;
        }

        /* FORMULARIO */

        .form-label {
            font-weight: 500;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(74,111,165,0.2);
        }

        /* BOTONES */

        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .btn-primary:hover {
            background-color: #e06b4d;
            border-color: #e06b4d;
        }

        /* ETIQUETA OPERADOR */

        .badge-operador {
            display: inline-block;
            background-color: var(--accent-color);
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            font-size: 14px;
        }

    </style>

</head>

<body>

<!-- ========================================== -->
<!-- BARRA DE NAVEGACIÓN -->
<!-- ========================================== -->

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">

    <div class="container">

        <!-- LOGOTIPO ORIGINAL HOGAREXPRESS -->

        <a class="navbar-brand" href="Articulos.php">

            <svg
                xmlns="http://www.w3.org/2000/svg"
                viewBox="0 0 40 40"
                width="38"
                height="38"
                aria-hidden="true">

                <defs>
                    <linearGradient
                        id="he-bg"
                        x1="0"
                        y1="0"
                        x2="1"
                        y2="1">

                        <stop
                            offset="0%"
                            stop-color="#ff8a6b"/>

                        <stop
                            offset="100%"
                            stop-color="#df5a3e"/>

                    </linearGradient>
                </defs>

                <rect
                    width="40"
                    height="40"
                    rx="10"
                    fill="url(#he-bg)"/>

                <path
                    d="M17.3 13.5a2.7 2.7 0 1 1 4.1 2.3c-.9.6-1.4 1.2-1.4 2.2v1.2M20 19.2 9.4 27.6c-.9.7-.4 2.2.8 2.2h19.6c1.2 0 1.7-1.5.8-2.2L20 19.2Z"
                    fill="none"
                    stroke="#fff"
                    stroke-width="2.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"/>

            </svg>

            <span>
                Hogar<span class="brand-light">Express</span>
            </span>

        </a>

        <!-- BOTÓN MENÚ MÓVIL -->

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
            aria-controls="navbarNav"
            aria-expanded="false"
            aria-label="Mostrar menú">

            <span class="navbar-toggler-icon"></span>

        </button>

        <!-- OPCIONES -->

        <div class="collapse navbar-collapse" id="navbarNav">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">

                    <a class="nav-link" href="Articulos.php">

                        <i class="bi bi-box-seam"></i>
                        Gestión de Artículos

                    </a>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link active"
                        aria-current="page"
                        href="Creacion_Usuario.php">

                        <i class="bi bi-people"></i>
                        Crear Usuario

                    </a>

                </li>

                <li class="nav-item">

                    <span class="nav-link text-white">

                        <i class="bi bi-person-circle"></i>

                        <?php echo $nombreAdministrador; ?>

                        (Administrador)

                    </span>

                </li>

                <li class="nav-item">

                    <a
                        class="nav-link"
                        href="../../controlador/controlador_usuarios/logout.php">

                        <i class="bi bi-box-arrow-right"></i>
                        Salir

                    </a>

                </li>

            </ul>

        </div>

    </div>

</nav>


<!-- ========================================== -->
<!-- SECCIÓN PRINCIPAL -->
<!-- ========================================== -->

<main class="container mt-5 mb-5">

    <div class="row justify-content-center">

        <div class="col-md-7">

            <div class="card shadow-sm">

                <!-- ENCABEZADO -->

                <div class="card-header text-center">

                    <h4>

                        <i class="bi bi-person-plus me-2"></i>

                        Crear Usuario Operativo

                    </h4>

                </div>

                <!-- CONTENIDO -->

                <div class="card-body p-4">

                    <div class="text-center mb-4">

                        <span class="badge-operador">

                            <i class="bi bi-shield-check"></i>

                            Perfil: Operador

                        </span>

                    </div>

                    <p class="text-center text-muted">

                        Registra nuevos usuarios operativos
                        para trabajar en HogarExpress.

                    </p>

                    <hr>

                    <!-- FORMULARIO -->

                    <form
                        method="POST"
                        action="../../controlador/controlador_usuarios/controlador_usuarios.php">

                        <!-- NOMBRE -->

                        <div class="mb-3">

                            <label
                                for="nombre"
                                class="form-label">

                                <i class="bi bi-person"></i>
                                Nombre del usuario

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                id="nombre"
                                name="nombre"
                                placeholder="Introduce el nombre del usuario"
                                maxlength="100"
                                required>

                        </div>

                        <!-- CORREO -->

                        <div class="mb-3">

                            <label
                                for="correo"
                                class="form-label">

                                <i class="bi bi-envelope"></i>
                                Correo electrónico

                            </label>

                            <input
                                type="email"
                                class="form-control"
                                id="correo"
                                name="correo"
                                placeholder="Introduce el correo electrónico"
                                maxlength="254"
                                required>

                        </div>

                        <!-- CONTRASEÑA -->

                        <div class="mb-3">

                            <label
                                for="password"
                                class="form-label">

                                <i class="bi bi-lock"></i>
                                Contraseña

                            </label>

                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                name="password"
                                placeholder="Introduce una contraseña segura"
                                minlength="8"
                                autocomplete="new-password"
                                required>

                            <div class="form-text">

                                La contraseña debe tener
                                al menos 8 caracteres.

                            </div>

                        </div>

                        <!-- MENSAJE INFORMATIVO -->

                        <div class="alert alert-info">

                            <i class="bi bi-info-circle"></i>

                            <strong>Importante:</strong>

                            El nuevo usuario será registrado
                            automáticamente con el perfil
                            de operador.

                            No tendrá acceso a las funciones
                            administrativas.

                        </div>

                        <!-- BOTÓN REGISTRAR -->

                        <div class="d-grid gap-2">

                            <button
                                type="submit"
                                name="insertar"
                                value="1"
                                class="btn btn-primary btn-lg">

                                <i class="bi bi-save me-2"></i>

                                Crear Usuario Operativo

                            </button>

                        </div>

                    </form>

                    <hr class="my-4">

                    <!-- VOLVER -->

                    <div class="d-grid">

                        <a
                            href="Articulos.php"
                            class="btn btn-secondary">

                            <i class="bi bi-arrow-left me-1"></i>

                            Volver a Gestión de Artículos

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</main>


<!-- BOOTSTRAP JAVASCRIPT -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>