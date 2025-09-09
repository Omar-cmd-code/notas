<?php
$cur=$_GET["cur"];
echo "$cur";
require "conexion.php";
$consulta = mysqli_query($conexion, "select * from modulos where curso='$cur'");
$n = mysqli_num_rows($consulta);
for ($i = 1; $i <= $n; $i++) {
    $fila = mysqli_fetch_array($consulta);
    echo "<option value ='". $fila["idmod"] ."'>".$fila["modulo"] . "</option>";
}
?>