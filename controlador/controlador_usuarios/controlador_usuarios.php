<?php

// ==========================================
// HOGAREXPRESS - CONTROLADOR DE USUARIOS
// ==========================================

// Conexión a la base de datos.
require_once __DIR__ . '/../../modelo/conexion.php';

// Sistema de autenticación y permisos.
require_once __DIR__ . '/../../modelo/auth.php';


// ==========================================
// RESPUESTAS JSON
// ==========================================

function responder_json(int $status, array $payload): void {

    http_response_code($status);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode($payload, JSON_UNESCAPED_UNICODE);

    exit;
}


// ==========================================
// REGISTRAR USUARIOS OPERATIVOS
// ==========================================

function insertar($nombre, $correo, $password, $conexion) {

    // Proteger la contraseña.
    $hash = password_hash($password, PASSWORD_DEFAULT);

    // Los nuevos usuarios serán operadores.
    $sql = "INSERT INTO usuarios
            (nombre, correo, password, rol)
            VALUES
            (:nombre, :correo, :password, 'operador')";

    $stmt = $conexion->prepare($sql);

    return $stmt->execute([

        ':nombre' => $nombre,

        ':correo' => $correo,

        ':password' => $hash

    ]);
}


// ==========================================
// VALIDAR INICIO DE SESIÓN
// ==========================================

function validar($conexion, $correo, $password) {

    $sql = "SELECT * FROM usuarios
            WHERE correo = :correo
            LIMIT 1";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([
        ':correo' => $correo
    ]);

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {

        return [
            'ok' => false,
            'error' => 'Correo o contraseña incorrectos'
        ];
    }

    $hashGuardado = (string) ($usuario['password'] ?? '');

    // Verificar contraseña protegida.
    $esValida = password_verify($password, $hashGuardado);


    // ======================================
    // COMPATIBILIDAD CON CUENTAS ANTIGUAS
    // ======================================

    if (
        !$esValida &&
        $hashGuardado !== '' &&
        password_get_info($hashGuardado)['algoName'] === 'unknown' &&
        hash_equals($hashGuardado, $password)
    ) {

        $esValida = true;

        // Convertir contraseña antigua a hash.
        $nuevoHash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $actualizar = $conexion->prepare(

            "UPDATE usuarios
             SET password = :password
             WHERE id = :id"

        );

        $actualizar->execute([

            ':password' => $nuevoHash,

            ':id' => $usuario['id']

        ]);
    }


    // ======================================
    // CONTRASEÑA INCORRECTA
    // ======================================

    if (!$esValida) {

        return [
            'ok' => false,
            'error' => 'Correo o contraseña incorrectos'
        ];
    }


    // ======================================
    // VERIFICAR ROL DEL USUARIO
    // ======================================

    $rol = $usuario['rol'] ?? '';

    // Solo permitimos roles reconocidos.
    if (!in_array($rol, ['admin', 'operador'], true)) {

        return [
            'ok' => false,
            'error' => 'La cuenta no tiene un rol válido'
        ];
    }


    // ======================================
    // CREAR SESIÓN SEGURA
    // ======================================

    session_regenerate_id(true);

    $_SESSION['usuario'] = [

        'id' => $usuario['id'],

        'nombre' => $usuario['nombre'] ?? '',

        'correo' => $usuario['correo'] ?? $correo,

        'rol' => $rol

    ];

    return [

        'ok' => true,

        'usuario' => $_SESSION['usuario']

    ];
}


// ==========================================
// MODIFICAR DATOS DE USUARIOS
// ==========================================

function editarDatos(
    $nombre,
    $correo,
    $password,
    $id,
    $conexion
) {

    $hash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    $sql = "UPDATE usuarios
            SET nombre = :nombre,
                correo = :correo,
                password = :password
            WHERE id = :id";

    $stmt = $conexion->prepare($sql);

    return $stmt->execute([

        ':nombre' => $nombre,

        ':correo' => $correo,

        ':password' => $hash,

        ':id' => $id

    ]);
}


// ==========================================
// ELIMINAR USUARIOS
// ==========================================

function eliminarDatos($id, $conexion) {

    $sql = "DELETE FROM usuarios
            WHERE id = :id";

    $stmt = $conexion->prepare($sql);

    return $stmt->execute([
        ':id' => $id
    ]);
}


// ==========================================
// CREACIÓN DE USUARIOS
// SOLO ADMINISTRADORES
// ==========================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && isset($_POST['insertar'])
) {

    // Verificar permisos de administrador.
    exigir_admin_json();

    $nombre = trim($_POST['nombre'] ?? '');

    $correo = trim($_POST['correo'] ?? '');

    $password = $_POST['password'] ?? '';


    // ======================================
    // VALIDAR CAMPOS
    // ======================================

    if (
        $nombre === '' ||
        !filter_var($correo, FILTER_VALIDATE_EMAIL) ||
        strlen($password) < 8
    ) {

        responder_json(400, [

            'ok' => false,

            'error' => 'Introduce nombre, correo válido y contraseña de al menos 8 caracteres'

        ]);
    }


    try {

        // ==================================
        // COMPROBAR CORREO DUPLICADO
        // ==================================

        $verificar = $conexion->prepare(

            "SELECT COUNT(*)
             FROM usuarios
             WHERE correo = :correo"

        );

        $verificar->execute([
            ':correo' => $correo
        ]);


        if ($verificar->fetchColumn() > 0) {

            responder_json(409, [

                'ok' => false,

                'error' => 'El correo ya está registrado'

            ]);
        }


        // ==================================
        // REGISTRAR NUEVO OPERADOR
        // ==================================

        insertar(
            $nombre,
            $correo,
            $password,
            $conexion
        );


        // ==================================
        // REDIRECCIÓN CORREGIDA
        // ==================================

        header(
            'Location: ../../view/Paginas/Creacion_Usuario.php'
        );

        exit;

    } catch (Throwable $e) {

        responder_json(500, [

            'ok' => false,

            'error' => 'No se pudo registrar el usuario'

        ]);
    }
}


// ==========================================
// INICIO DE SESIÓN
// ==========================================

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    &&
    (
        isset($_POST['buscar'])
        ||
        (
            isset($_POST['correo'], $_POST['password'])
            &&
            !isset($_POST['insertar'])
        )
    )
) {

    $correo = trim($_POST['correo'] ?? '');

    $password = $_POST['password'] ?? '';


    // ======================================
    // COMPROBAR CAMPOS
    // ======================================

    if (
        $correo === ''
        ||
        $password === ''
    ) {

        responder_json(400, [

            'ok' => false,

            'error' => 'Ingresa tu correo y contraseña'

        ]);
    }


    try {

        // ==================================
        // VALIDAR CREDENCIALES
        // ==================================

        $resultado = validar(
            $conexion,
            $correo,
            $password
        );


        if (!$resultado['ok']) {

            responder_json(
                401,
                $resultado
            );
        }


        // ==================================
        // INICIO DE SESIÓN CORRECTO
        // ==================================

        responder_json(
            200,
            $resultado
        );

    } catch (Throwable $e) {

        responder_json(500, [

            'ok' => false,

            'error' => 'Error interno al validar credenciales'

        ]);
    }
}