<?php
include("conexion.php");

$notas = $_POST['nota'];
$idnotas = $_POST['idnota'];
$trim = $_POST['trim'];

$n = count($notas);

for ($i = 0; $i < $n; $i++) {
    $consulta = "UPDATE notas SET `$trim` = ".$notas[$i]." WHERE id = ".$idnotas[$i];

    mysqli_query($conexion, $consulta);
}
header("location:lista.php");

?>