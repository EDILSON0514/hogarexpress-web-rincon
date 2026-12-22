<?php
require_once __DIR__ . '/../../modelo/auth.php';

exigir_sesion_pagina('/proyecto/view/Paginas/login.php');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acerca de Nosotros - HogarExpress</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>
        :root {
            --primary-color: #4a6fa5;
            --secondary-color: #ff7e5f;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --accent-color: #6bbd99;
        }

        body {
            background-color: var(--light-color);
        }

        .navbar {
            background-color: var(--primary-color) !important;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-light {
            font-weight: 400;
            opacity: 0.92;
        }

        .nav-link {
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            color: var(--secondary-color) !important;
            font-weight: 600;
        }

        .hero-section {
            background: linear-gradient(
                135deg,
                var(--primary-color),
                var(--accent-color)
            );
            padding: 5rem 0;
            color: white;
        }

        .btn-primary {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .btn-primary:hover {
            background-color: #e06b4d;
            border-color: #e06b4d;
        }

        .about-section {
            background-color: var(--light-color);
            padding: 4rem 0;
        }

        footer {
            background-color: var(--dark-color);
            padding: 2rem 0;
        }

        .img-fluid {
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .img-fluid:hover {
            transform: scale(1.02);
        }

        h2 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background-color: rgba(74, 111, 165, 0.1);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            color: var(--primary-color);
            font-size: 28px;
        }
    </style>
</head>

<body>

    <!-- MENÚ DE NAVEGACIÓN -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">

            <a class="navbar-brand" href="Articulos.php">
                <span>
                    Hogar<span class="brand-light">Express</span>
                </span>
            </a>

            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">

                    <?php if (es_admin()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="Creacion_Usuario.php">
                                Creación Usuarios
                            </a>
                        </li>
                    <?php endif; ?>

                    <li class="nav-item">
                        <a class="nav-link" href="Articulos.php">
                            Gestión de Artículos
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="Acerca.php">
                            Acerca de
                        </a>
                    </li>

                    <li class="nav-item">
                        <a
                            class="nav-link"
                            href="/proyecto/controlador/controlador_usuarios/logout.php">
                            Salir
                        </a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>

    <!-- PRESENTACIÓN -->
    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold">
                Acerca de Nosotros
            </h1>

            <p class="lead">
                Todo lo que necesitas para tu hogar en un solo lugar
            </p>
        </div>
    </header>

    <!-- QUIÉNES SOMOS -->
    <section class="about-section">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-md-6 mb-4 mb-md-0">
                    <img
                        src="https://images.unsplash.com/photo-1556905055-8f358a7a47b2?ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=600&amp;q=80"
                        alt="Productos para el hogar"
                        class="img-fluid rounded">
                </div>

                <div class="col-md-6">
                    <h2>¿Quiénes somos?</h2>

                    <p class="lead">
                        HogarExpress es tu tienda de confianza
                        para todos los productos básicos del hogar.
                    </p>

                    <p>
                        Desde 2010, nos hemos comprometido a ofrecer
                        productos de calidad a precios accesibles
                        para hacer tu vida más fácil.

                        Nuestro equipo está compuesto por expertos
                        en hogar que seleccionan cuidadosamente
                        cada producto que ofrecemos.
                    </p>

                    <p>
                        Nuestros valores fundamentales incluyen
                        la calidad, la accesibilidad y el servicio
                        al cliente.

                        Creemos que un hogar bien equipado es la
                        base para una vida feliz y productiva.
                    </p>

                    <div class="d-flex gap-3 mt-4">
                        <a
                            href="Articulos.php"
                            class="btn btn-primary btn-lg px-4">
                            Nuestros productos
                        </a>

                        <a
                            href="#contacto"
                            class="btn btn-outline-primary btn-lg px-4">
                            Contacto
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- BENEFICIOS -->
    <section class="py-5 bg-white">
        <div class="container">

            <div class="row text-center mb-5">
                <div class="col">
                    <h2>Por qué elegirnos</h2>
                </div>
            </div>

            <div class="row g-4">

                <!-- CALIDAD -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">

                            <div class="feature-icon">
                                <i class="bi bi-patch-check"></i>
                            </div>

                            <h5 class="card-title">
                                Calidad garantizada
                            </h5>

                            <p class="card-text">
                                Todos nuestros productos pasan
                                por rigurosos controles de calidad
                                antes de llegar a tu hogar.
                            </p>

                        </div>
                    </div>
                </div>

                <!-- PRECIOS -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">

                            <div class="feature-icon">
                                <i class="bi bi-currency-dollar"></i>
                            </div>

                            <h5 class="card-title">
                                Precios bajos
                            </h5>

                            <p class="card-text">
                                Trabajamos directamente con
                                fabricantes para ofrecerte
                                los mejores precios sin intermediarios.
                            </p>

                        </div>
                    </div>
                </div>

                <!-- ENTREGA -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">

                            <div class="feature-icon">
                                <i class="bi bi-truck"></i>
                            </div>

                            <h5 class="card-title">
                                Entrega rápida
                            </h5>

                            <p class="card-text">
                                Recibe tus productos en 24-48 horas
                                con nuestro servicio de entrega express.
                            </p>

                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- PIE DE PÁGINA -->
    <footer class="text-white" id="contacto">
        <div class="container">

            <div class="row py-5">

                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="mb-3">
                        HogarExpress
                    </h5>

                    <p>
                        Tu tienda de confianza para todos
                        los productos básicos del hogar.

                        Calidad, precio y servicio en un solo lugar.
                    </p>
                </div>

                <div class="col-md-4 mb-4 mb-md-0">
                    <h5 class="mb-3">
                        Enlaces rápidos
                    </h5>

                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <a
                                href="Articulos.php"
                                class="text-white text-decoration-none">
                                Gestión de Artículos
                            </a>
                        </li>

                        <li class="mb-2">
                            <a
                                href="Acerca.php"
                                class="text-white text-decoration-none">
                                Acerca de
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-md-4">
                    <h5 class="mb-3">
                        Contacto
                    </h5>

                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="bi bi-geo-alt-fill me-2"></i>
                            Av. Principal 123, Ciudad
                        </li>

                        <li class="mb-2">
                            <i class="bi bi-telephone-fill me-2"></i>
                            (123) 456-7890
                        </li>

                        <li class="mb-2">
                            <i class="bi bi-envelope-fill me-2"></i>
                            info@hogarexpress.com
                        </li>
                    </ul>
                </div>

            </div>

            <div class="border-top pt-4 text-center">
                <p class="mb-0">
                    © 2024 HogarExpress.
                    Todos los derechos reservados.
                </p>
            </div>

        </div>
    </footer>

    <!-- BOOTSTRAP JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>