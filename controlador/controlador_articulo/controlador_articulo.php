<?php
declare(strict_types=1);

require_once __DIR__ . '/../../modelo/auth.php';

// Verificar que exista una sesión activa.
exigir_sesion_pagina('/proyecto/view/Paginas/login.php');

function articuloVacio(): array
{
    return [
        'id_articulo' => '',
        'codigo' => '',
        'nombre' => '',
        'descripcion' => '',
        'precio' => '',
        'stock' => ''
    ];
}

function redirigir(
    ?array $articulo = null,
    string $mensaje = '',
    string $tipo = 'info'
): never {
    if ($articulo !== null) {
        $_SESSION['articulo'] = $articulo;
    } else {
        unset($_SESSION['articulo']);
    }

    if ($mensaje !== '') {
        $_SESSION['mensaje'] = $mensaje;
        $_SESSION['tipo_mensaje'] = $tipo;
    } else {
        unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']);
    }

    header('Location: /proyecto/view/Paginas/Articulos.php');
    exit;
}

function obtenerValor(
    array $fila,
    array $claves,
    string $default = ''
): string {
    foreach ($claves as $clave) {
        if (array_key_exists($clave, $fila)) {
            return (string) $fila[$clave];
        }
    }

    return $default;
}

// Aceptar únicamente solicitudes POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirigir();
}

// Obtener acción y datos del formulario.
$accion = (string) ($_POST['accion'] ?? '');

$idArticulo = trim((string) ($_POST['id_articulo'] ?? ''));

$codigo = trim((string) (
    $_POST['codigo'] ?? $_POST['Codigo'] ?? $_POST['busqueda'] ?? ''
));

$nombre = trim((string) ($_POST['nombre'] ?? ''));
$descripcion = trim((string) ($_POST['descripcion'] ?? ''));
$precio = trim((string) ($_POST['precio'] ?? ''));
$stock = trim((string) ($_POST['stock'] ?? ''));

$datosFormulario = [
    'id_articulo' => $idArticulo,
    'codigo' => $codigo,
    'nombre' => $nombre,
    'descripcion' => $descripcion,
    'precio' => $precio,
    'stock' => $stock
];

try {
    // Conexión a la base de datos.
    $conexion = new PDO(
        'mysql:host=127.0.0.1;dbname=nuevo_proyecto;charset=utf8mb4',
        'root',
        '',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );

    switch ($accion) {

        // ======================================
        // BUSCAR
        // ======================================
        case 'buscar':

            $resultado = false;

            if ($codigo !== '') {
                $stmt = $conexion->prepare(
                    'SELECT * FROM articulos
                     WHERE Codigo = :codigo
                     LIMIT 1'
                );

                $stmt->execute([':codigo' => $codigo]);
                $resultado = $stmt->fetch();

                if (!$resultado && ctype_digit($codigo)) {
                    $stmt = $conexion->prepare(
                        'SELECT * FROM articulos
                         WHERE id_articulo = :id
                         LIMIT 1'
                    );

                    $stmt->execute([':id' => (int) $codigo]);
                    $resultado = $stmt->fetch();
                }

            } elseif ($nombre !== '') {
                $stmt = $conexion->prepare(
                    'SELECT * FROM articulos
                     WHERE nombre LIKE :nombre
                     LIMIT 1'
                );

                $stmt->execute([
                    ':nombre' => '%' . $nombre . '%'
                ]);

                $resultado = $stmt->fetch();

            } else {
                redirigir(
                    articuloVacio(),
                    'Escribe un código o nombre para buscar.',
                    'warning'
                );
            }

            if (!$resultado) {
                redirigir(
                    articuloVacio(),
                    'No se encontró ningún artículo.',
                    'warning'
                );
            }

            $articuloEncontrado = [
                'id_articulo' => obtenerValor(
                    $resultado,
                    ['id_articulo', 'ID_ARTICULO']
                ),
                'codigo' => obtenerValor(
                    $resultado,
                    ['Codigo', 'codigo', 'CODIGO']
                ),
                'nombre' => obtenerValor(
                    $resultado,
                    ['nombre', 'Nombre', 'NOMBRE']
                ),
                'descripcion' => obtenerValor(
                    $resultado,
                    ['descripcion', 'Descripcion', 'DESCRIPCION']
                ),
                'precio' => obtenerValor(
                    $resultado,
                    ['precio', 'Precio', 'PRECIO']
                ),
                'stock' => obtenerValor(
                    $resultado,
                    ['stock', 'Stock', 'STOCK']
                )
            ];

            redirigir(
                $articuloEncontrado,
                'Artículo encontrado correctamente.',
                'success'
            );

        // ======================================
        // INSERTAR
        // ======================================
        case 'insertar':

            if (
                $codigo === '' ||
                $nombre === '' ||
                $precio === '' ||
                $stock === ''
            ) {
                redirigir(
                    $datosFormulario,
                    'Completa Código, Nombre, Precio y Stock.',
                    'warning'
                );
            }

            if (!is_numeric($precio) || (float) $precio < 0) {
                redirigir(
                    $datosFormulario,
                    'El precio debe ser un número válido.',
                    'warning'
                );
            }

            if (!ctype_digit($stock)) {
                redirigir(
                    $datosFormulario,
                    'El stock debe ser un número entero mayor o igual a cero.',
                    'warning'
                );
            }

            $stmt = $conexion->prepare(
                'INSERT INTO articulos
                 (nombre, descripcion, precio, stock, Codigo)
                 VALUES
                 (:nombre, :descripcion, :precio, :stock, :codigo)'
            );

            $stmt->execute([
                ':nombre' => $nombre,
                ':descripcion' => $descripcion,
                ':precio' => $precio,
                ':stock' => (int) $stock,
                ':codigo' => $codigo
            ]);

            redirigir(
                articuloVacio(),
                'Artículo insertado correctamente.',
                'success'
            );

        // ======================================
        // MODIFICAR
        // ======================================
        case 'modificar':

            if ($idArticulo === '' || !ctype_digit($idArticulo)) {
                redirigir(
                    $datosFormulario,
                    'Primero busca o selecciona un artículo.',
                    'warning'
                );
            }

            if (
                $codigo === '' ||
                $nombre === '' ||
                $precio === '' ||
                $stock === ''
            ) {
                redirigir(
                    $datosFormulario,
                    'Completa Código, Nombre, Precio y Stock.',
                    'warning'
                );
            }

            if (!is_numeric($precio) || (float) $precio < 0) {
                redirigir(
                    $datosFormulario,
                    'El precio no es válido.',
                    'warning'
                );
            }

            if (!ctype_digit($stock)) {
                redirigir(
                    $datosFormulario,
                    'El stock debe ser un número entero mayor o igual a cero.',
                    'warning'
                );
            }

            $verifica = $conexion->prepare(
                'SELECT id_articulo FROM articulos
                 WHERE id_articulo = :id LIMIT 1'
            );

            $verifica->execute([
                ':id' => (int) $idArticulo
            ]);

            if (!$verifica->fetch()) {
                redirigir(
                    articuloVacio(),
                    'El artículo ya no existe.',
                    'warning'
                );
            }

            $stmt = $conexion->prepare(
                'UPDATE articulos SET
                    nombre = :nombre,
                    descripcion = :descripcion,
                    precio = :precio,
                    stock = :stock,
                    Codigo = :codigo
                 WHERE id_articulo = :id'
            );

            $stmt->execute([
                ':nombre' => $nombre,
                ':descripcion' => $descripcion,
                ':precio' => $precio,
                ':stock' => (int) $stock,
                ':codigo' => $codigo,
                ':id' => (int) $idArticulo
            ]);

            redirigir(
                articuloVacio(),
                'Artículo modificado correctamente.',
                'success'
            );

        // ======================================
        // ELIMINAR
        // ======================================
        case 'eliminar':

            if ($idArticulo === '' || !ctype_digit($idArticulo)) {
                redirigir(
                    $datosFormulario,
                    'Primero busca o selecciona el artículo.',
                    'warning'
                );
            }

            $stmt = $conexion->prepare(
                'DELETE FROM articulos
                 WHERE id_articulo = :id'
            );

            $stmt->execute([
                ':id' => (int) $idArticulo
            ]);

            if ($stmt->rowCount() > 0) {
                redirigir(
                    articuloVacio(),
                    'Artículo eliminado correctamente.',
                    'success'
                );
            }

            redirigir(
                articuloVacio(),
                'No se encontró el artículo para eliminar.',
                'warning'
            );

        // ======================================
        // ACCIÓN NO RECONOCIDA
        // ======================================
        default:

            redirigir(
                articuloVacio(),
                'Acción no reconocida.',
                'warning'
            );
    }

} catch (PDOException $e) {
    error_log(
        'Error en controlador de artículos: ' . $e->getMessage()
    );

    redirigir(
        $datosFormulario,
        'No se pudo completar la operación. Revisa los datos.',
        'danger'
    );
}