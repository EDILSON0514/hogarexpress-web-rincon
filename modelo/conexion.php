    <?php

    $usuario="root";
    $password="";
    try {
        $conexion = new PDO('mysql:host=localhost; dbname=nuevo_proyecto', $usuario, $password);
        
    } catch (PDOException $e) {
        echo "ERROR $e";
    }

    ?>



