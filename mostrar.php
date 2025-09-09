<?php
$c = $_GET["c"]; 
$m = $_GET["m"]; 
$t = $_GET["t"]; 

include("conexion.php");


$consulta = mysqli_query(
    $conexion,
    "SELECT n.id,n.ci,a.nom,n.curso,n.idmod,m.modulo,n.$t
     FROM alumnos a, notas n, modulos m
     where n.ci = a.ci and n.idmod=m.idmod and n.idmod = '$m' and n.curso='$c' "
);

$n = mysqli_num_rows($consulta);
echo "<form method='post' action='actualizar.php'>";
echo "<input type=hidden name=trim value='$t'>";
echo '<div style="max-width: 900px;">';
echo '<table class="table table-dark table-striped table-bordered" style="width: auto;">';
echo '<thead>
        <tr>
            <th>Id</th>
            <th>ci</th>
            <th>nombre</th>
            <th>curso</th>
            <th>IDModulo</th>
            <th>Modulo</th>
            <th>Nota</th>
        </tr>
      </thead>
      <tbody>';

for ($i = 0; $i < $n; $i++) {
    $fila = mysqli_fetch_array($consulta);
    $id  = $fila[0];
    $ci  = $fila[1];
    $nom  = $fila[2];
    $cur = $fila[3];
    $idmod = $fila[4];
    $mod = $fila[5];
    $nota  = $fila[6]; 

    echo "<tr>
            <td>$id</td>
            <td>$ci</td>
            <td>$nom</td>
            <td>$cur</td>
            <td>$idmod</td>
            <td>$mod</td>
            <input type=hidden name=idnota[] value='$id'>
            <td><input type=text name=nota[] value ='$nota' style='width: 50px;'></td>
          </tr>";
}

echo '</tbody></table>';
echo '</div>';

echo "<input type='submit' class='btn btn-success' value='Actualizar notas'>
</form>";
?>

