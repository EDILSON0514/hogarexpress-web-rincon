<?php
header('Content-Type: application/json; charset=utf-8');

include ('../../modelo/conexion.php');

function obtenerValorTabla(array $fila, array $claves, $default = '') {
    foreach ($claves as $clave) {
        if (array_key_exists($clave, $fila) && $fila[$clave] !== null) {
            return (string)$fila[$clave];
        }
    }
    return $default;
}

try {
    $sql = "SELECT * FROM articulos";
    $enviar = $conexion->prepare($sql);
    $enviar->execute();
    $datos = $enviar->fetchAll(PDO::FETCH_ASSOC);

    $data = [];

    foreach ($datos as $value) {
        $precioRaw = obtenerValorTabla($value, ['precio', 'Precio', 'PRECIO'], '0');
        $precioNumerico = is_numeric($precioRaw) ? (float)$precioRaw : 0;

        $data[] = [
            'id_articulo'  => obtenerValorTabla($value, ['id_articulo', 'ID_ARTICULO']),
            'codigo'       => obtenerValorTabla($value, ['Codigo', 'codigo', 'CODIGO']),
            'nombre'       => obtenerValorTabla($value, ['nombre', 'Nombre', 'NOMBRE']),
            'descripcion'  => obtenerValorTabla($value, ['descripcion', 'Descripcion', 'DESCRIPCION']),
            'stock'        => obtenerValorTabla($value, ['stock', 'Stock', 'STOCK'], '0'),
            'precio'       => $precioRaw,
            'precio_tabla' => number_format($precioNumerico, 2)
        ];
    }

    echo json_encode(['data' => $data], JSON_UNESCAPED_UNICODE);
} catch (PDOException $e) {
    echo json_encode([
        'data' => [],
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
?>