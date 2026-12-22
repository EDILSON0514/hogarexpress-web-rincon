<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido.'], JSON_UNESCAPED_UNICODE);
    exit;
}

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

$input = json_decode(file_get_contents('php://input'), true);
$items = $input['items'] ?? [];
$clienteNombre = trim((string)($input['cliente_nombre'] ?? ''));
$clienteId = trim((string)($input['cliente_identificacion'] ?? ''));

if ($clienteNombre === '' || $clienteId === '') {
    echo json_encode(['ok' => false, 'error' => 'Nombre e identificación del cliente son obligatorios.'], JSON_UNESCAPED_UNICODE);
    exit;
}
if (!is_array($items) || count($items) === 0) {
    echo json_encode(['ok' => false, 'error' => 'No hay artículos para despachar.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$cantidades = [];
$codigosMap = [];
foreach ($items as $item) {
    $id   = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT);
    $cant = filter_var($item['cantidad'] ?? null, FILTER_VALIDATE_INT);
    if ($id === false || $id <= 0 || $cant === false || $cant <= 0) {
        echo json_encode(['ok' => false, 'error' => 'Artículo o cantidad inválidos.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $cantidades[$id] = ($cantidades[$id] ?? 0) + $cant;
    if (!isset($codigosMap[$id])) {
        $codigosMap[$id] = trim((string)($item['codigo'] ?? ''));
    }
}

try {
    $conexion->beginTransaction();

    $stmtSelect = $conexion->prepare('SELECT nombre, precio, stock FROM articulos WHERE id_articulo = ? FOR UPDATE');
    $stmtUpdate = $conexion->prepare('UPDATE articulos SET stock = stock - ? WHERE id_articulo = ? AND stock >= ?');

    $detalles = [];
    $totalUnidades = 0;
    $totalValor = 0.0;

    foreach ($cantidades as $id => $cant) {
        $stmtSelect->execute([$id]);
        $row = $stmtSelect->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            throw new RuntimeException("El artículo con ID $id no existe.");
        }

        $stockActual = (int)$row['stock'];
        if ($stockActual < $cant) {
            throw new RuntimeException("Stock insuficiente para \"{$row['nombre']}\" (disponible: $stockActual, solicitado: $cant).");
        }

        $stmtUpdate->execute([$cant, $id, $cant]);
        if ($stmtUpdate->rowCount() !== 1) {
            throw new RuntimeException("No se pudo descontar stock para \"{$row['nombre']}\".");
        }

        $precio = (float)$row['precio'];
        $subtotal = round($precio * $cant, 2);
        $totalUnidades += $cant;
        $totalValor = round($totalValor + $subtotal, 2);

        $detalles[] = [
            'id_articulo' => $id,
            'codigo'      => $codigosMap[$id] ?? '',
            'nombre'      => (string)$row['nombre'],
            'cantidad'    => $cant,
            'precio'      => $precio,
            'subtotal'    => $subtotal
        ];
    }

    $numeroOrden = 'ORD-' . date('ymd-His') . '-' . random_int(10, 99);
    $fechaHora = date('Y-m-d H:i:s');

    $stmtCab = $conexion->prepare(
        'INSERT INTO despachos (numero_orden, cliente_nombre, cliente_identificacion, total_unidades, total_valor, creado_en)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmtCab->execute([$numeroOrden, $clienteNombre, $clienteId, $totalUnidades, $totalValor, $fechaHora]);
    $idDespacho = (int)$conexion->lastInsertId();

    $stmtDet = $conexion->prepare(
        'INSERT INTO despacho_detalle (id_despacho, id_articulo, codigo, nombre, cantidad, precio_unitario, subtotal)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );

    foreach ($detalles as $d) {
        $stmtDet->execute([
            $idDespacho,
            $d['id_articulo'],
            $d['codigo'],
            $d['nombre'],
            $d['cantidad'],
            $d['precio'],
            $d['subtotal']
        ]);
    }

    $conexion->commit();
    echo json_encode([
        'ok' => true,
        'numero_orden' => $numeroOrden,
        'fecha_hora' => $fechaHora
    ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }
    echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}