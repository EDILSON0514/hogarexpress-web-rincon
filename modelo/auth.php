<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function usuario_actual(): ?array {
    return $_SESSION['usuario'] ?? null;
}

function es_admin(): bool {
    return (usuario_actual()['rol'] ?? '') === 'admin';
}

function exigir_sesion_pagina(string $loginUrl = '/proyecto/view/Paginas/login.php'): void {
    if (!usuario_actual()) {
        header("Location: $loginUrl");
        exit;
    }
}

function exigir_sesion_json(): array {
    $u = usuario_actual();
    if (!$u) {
        http_response_code(401);
        echo json_encode(['ok' => false, 'error' => 'No autenticado']);
        exit;
    }
    return $u;
}

function exigir_admin_json(): array {
    $u = exigir_sesion_json();
    if (($u['rol'] ?? '') !== 'admin') {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Requiere rol admin']);
        exit;
    }
    return $u;
}