<?php
$m = $_GET["m"]; 
$t = $_GET["t"];
$ci = isset($_GET["ci"]) ? $_GET["ci"] : ''; // Recibe el CI, si existe

include("conexion.php");

// Construye la consulta SQL de manera dinámica
$sql_query = "SELECT 
    a.ci,
    a.nom, 
    n.t1 as nota1, 
    n.t2 as nota2, 
    n.t3 as nota3, 
    (n.t1 + n.t2 + n.t3) / 3 as Prom
FROM 
    alumnos a, 
    notas n
WHERE 
    a.ci = n.ci AND n.idmod = '$m'";

// Agrega la condición de CI si el campo no está vacío
if (!empty($ci)) {
    $sql_query .= " AND a.ci = '$ci'";
}

$consulta = mysqli_query($conexion, $sql_query);

$n = mysqli_num_rows($consulta);

if ($n > 0) {
    echo "<form method='post' action='actualizar.php'>";
    echo '<div class="table-responsive">'; // Agrega la clase 'table-responsive' de Bootstrap
    echo '<table class="table table-dark table-striped table-bordered table-sm">'; // Se añadió 'table-sm' para una tabla más compacta en móviles
    echo '<thead>
            <tr>
                <th>CI</th>
                <th>Nombre</th>
                <th>Trimestre 1</th>
                <th>Trimestre 2</th>
                <th>Trimestre 3</th>
                <th>Promedio</th>
                <th>Observación</th>
            </tr>
          </thead>
          <tbody>';

    for ($i = 0; $i < $n; $i++) {
        $fila = mysqli_fetch_array($consulta);
        $ci_db = $fila['ci']; // Obtiene el CI del resultado de la consulta
        $nom   = $fila['nom'];
        $trim1 = $fila['nota1'];
        $trim2 = $fila['nota2'];
        $trim3 = $fila['nota3'];
        $prom  = number_format($fila['Prom'], 2);

        // Aquí se evalúa el estado
        $estado = ($prom > 61) ? '<strong style="color: green;">APROBO</strong>' : '<strong style="color: red;">REPROBO</strong>';
        
        echo "<tr>
                <td>$ci_db</td>
                <td>$nom</td>
                <td>$trim1</td>
                <td>$trim2</td>
                <td>$trim3</td>
                <td>$prom</td>
                <td>$estado</td>
              </tr>";
    }

    echo '</tbody></table>';
    echo '</div>';
    echo "<input type='hidden' name='modulo' value='$m'>";
    echo "<input type='hidden' name='trimestre' value='$t'>";
    echo "<input type='hidden' name='ci' value='$ci'>";
    // El formulario y el botón de actualización estaban comentados, los mantengo igual
    //echo "<input type='submit' class='btn btn-success' value='Actualizar notas'></form>";
} else {
    echo "<p style='color: white;'>No se encontraron resultados para los criterios de búsqueda.</p>";
}
?>