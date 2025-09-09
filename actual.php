<?php
$ci = $_POST["ci"];
$nom = $_POST["nom"];

echo "$ci - $nom";

require "conexion.php";

$consulta = mysqli_query($conexion, "update alumnos set nom='$nom' where ci='$ci'");

header("location:editar.php");
?>