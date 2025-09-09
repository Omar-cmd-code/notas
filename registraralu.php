<?php 
require "conexion.php";

$ci = $_POST["ci"];
$nom = $_POST["nom"];
$sexo = $_POST["sexo"];
$curso = $_POST["curso"];

// Insertar alumno
$consulta = mysqli_query($conexion, "INSERT INTO alumnos VALUES('$ci','$nom','$sexo','$curso')");

if ($consulta) {
    // Obtener todos los módulos
    $consulta2 = mysqli_query($conexion, "SELECT * FROM modulos");
    $n = mysqli_num_rows($consulta2);

    // Insertar notas para cada módulo
    for ($i = 1; $i <= $n; $i++) {
        $fila = mysqli_fetch_array($consulta2);
        $modulo = $fila["modulo"];
        mysqli_query($conexion, "INSERT INTO notas VALUES (null, '$ci', '$curso', '$modulo', 0, 0, 0)");
    }

    echo "ok";
} else {
    echo "error";
}
?>
