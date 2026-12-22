<?php
header('Content-Type: application/json; charset=utf-8');

ob_start();
require_once '../../modelo/conexion.php';
$salidaConexion = trim(ob_get_clean());

if (!isset($conexion) || !($conexion instanceof PDO)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'No se pudo conectar a la BD. ' . $salidaConexion], JSON_UNESCAPED_UNICODE);
    exit;
}

$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$conexion->exec('SET NAMES utf8mb4');

try {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        $cab = $conexion->prepare('SELECT * FROM despachos WHERE id_despacho = ? LIMIT 1');
        $cab->execute([$id]);
        $orden = $cab->fetch(PDO::FETCH_ASSOC);

        if (!$orden) {
            echo json_encode(['ok' => false, 'error' => 'Orden no encontrada.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $det = $conexion->prepare('SELECT codigo, nombre, cantidad, precio_unitario, subtotal FROM despacho_detalle WHERE id_despacho = ? ORDER BY id_detalle ASC');
        $det->execute([$id]);
        echo json_encode(['ok' => true, 'orden' => $orden, 'detalle' => $det->fetchAll(PDO::FETCH_ASSOC)], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $stmt = $conexion->query(
        'SELECT id_despacho, numero_orden, cliente_nombre, cliente_identificacion, total_unidades, total_valor, creado_en
         FROM despachos ORDER BY id_despacho DESC LIMIT 50'
    );
    echo json_encode(['ok' => true, 'ordenes' => $stmt->fetchAll(PDO::FETCH_ASSOC)], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}