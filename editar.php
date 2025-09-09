<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Clinica Martinez</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="datatables/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="styles/estilos.css">
    <style>
        /* Estilos para el fondo oscuro */
        body {
            font-family: 'Inter', sans-serif;
            background: #121212; /* Fondo oscuro principal */
            color: #e0e0e0; /* Color de texto claro */
            position: relative;
            overflow-x: hidden;
        }

        /* Imagen de fondo y superposición */
        .background-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            background-image: url('img/1.png');
            background-size: cover;
            background-position: center;
        }

        .background-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background-color: rgba(18, 18, 18, 0.85); /* Capa oscura semitransparente más intensa */
        }
        
        /* Estilo del contenedor principal */
        .container {
            background-color: rgba(31, 41, 55, 0.8); /* Color de fondo oscuro para el contenedor */
            backdrop-filter: blur(5px);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2), 0 10px 15px rgba(0, 0, 0, 0.25);
            border: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 2rem;
            margin-bottom: 2rem;
        }

        .banner {
            background: linear-gradient(to right, #000000, #343a40);
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .banner h1 {
            font-weight: bold;
            font-size: 2rem;
        }

        label {
            font-weight: bold;
        }

        table.table {
            color: white;
        }

        thead {
            background-color: #000; /* Encabezado negro */
            color: white;
        }

        tbody tr {
            background-color: #2c2c2c; /* Color plomo */
            color: white;
        }

        .form-control {
            background-color: #444;
            color: white;
            border: 1px solid #666;
        }

        .btn-warning {
            color: black;
            font-weight: bold;
        }

        h3 {
            margin-bottom: 20px;
        }
        .f {
          margin: 5px;
          border-radius: 25px;
          background-image: linear-gradient(45deg, #1A2980, #26D0CE);
          border: none;
          color: white;
          font-weight: bold;
          font-size: 16px;
          box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
          transition: all 0.3s ease;
          padding: 12px 24px;
        }

        /* Efecto al pasar el mouse por encima del botón */
        .f:hover {
          background-image: linear-gradient(45deg, #26D0CE, #1A2980);
          transform: translateY(-3px);
          box-shadow: 0 8px 12px rgba(0, 0, 0, 0.3);
        }

        /* Efecto al hacer clic en el botón */
        .f:active {
          transform: translateY(1px);
          box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }
            /* --- Texto y bordes generales --- */
        .table-custom {
          border-collapse: collapse;
          width: 100%;
        }

        .table-custom th, 
        .table-custom td {
          border: 1px solid rgba(255, 255, 255, 0.2); /* Bordes claros */
          padding: 8px;
        }

        /* --- Encabezado --- */
        .table-custom thead th {
          background-color: #1f1f1f; /* Fondo más oscuro para encabezado */
          color: #ffffff; /* Texto blanco */
          position: relative;
        }
        /* --- Estilos para los enlaces del menú con iconos --- */
        .menu-bar {
            display: flex;
            justify-content: center; /* Centra los elementos */
            gap: 1.5rem;
            margin-top: 1rem;
        }
        
        .menu-bar a {
            color: #e0e0e0;
            text-decoration: none;
            padding: 0.75rem 1.5rem; /* Aumenta el padding para mayor tamaño */
            border-radius: 0.5rem;
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center; /* Centra el icono y el texto */
            gap: 0.5rem; /* Espacio entre el icono y el texto */
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .menu-bar a:hover {
            background-color: #26D0CE;
            color: #121212;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            transform: translateY(-2px);
        }
    </style>
</head>

<body>
    <div class="container">
         <div class="logo-section">
            <center><img src="img/banner2.png"></center>
             </div>
        <div class="row">
            <div class="menu-bar">
        <a href="#" class="menu-link-inicio"><i class='bx bxs-home' ></i>Inicio</a>
        <a href="lista.php" class="menu-link"><i class='bx bxs-bar-chart-alt-2' ></i>Calificaciones</a>
        <a href="editar.php" class="menu-link"><i class='bx bxs-group' ></i>Lista de Alumnos</a>
        <a href="registro.php" class="menu-link"><i class='bx bxs-user-plus' ></i>Registro de Alumnos</a>
      </div>
        </div>
    </div>  
    <div class="container">
        <div class="row banner">
            <h1>Actualización de datos</h1>
        </div>
        <div class="row">
            <h3>Lista de alumnos</h3>
            <?php
            require "conexion.php";
            $consulta = mysqli_query($conexion, "select * from alumnos");
            $n = mysqli_num_rows($consulta);
            $alumnos = mysqli_fetch_all($consulta, MYSQLI_ASSOC);
            ?>
            <table class='table'>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>C.I.</th>
                        <th>Apellidos y Nombres</th>
                        <th>Sexo</th>
                        <th>Curso</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    for ($i = 0; $i < count($alumnos); $i++) {
                        $fila = $alumnos[$i];
                        $ci = $fila['ci'];
                        $nom = $fila['nom'];
                        $sexo = $fila['sexo'];
                        $curso = $fila['curso'];
                    ?>
                        <tr>
                            <td><?php echo $i + 1; ?></td>
                            <td><?php echo $ci; ?></td>
                            <td>
                                <form method='post' action='actual.php'>
                                    <input type='text' name='nom' value='<?php echo $nom; ?>' class='form-control'>
                                    <input type='hidden' name='ci' value='<?php echo $ci; ?>'>
                            </td>
                            <td><?php echo $sexo; ?></td>
                            <td><?php echo $curso; ?></td>
                            <td>
                                <input type='submit' value='Actualizar' class='btn btn-warning'>
                                </form>
                            </td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="background-wrapper"></div>
    <div class="background-overlay"></div>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <!-- Footer -->
    <footer class="text-white text-center mt-5 w-100">
      <center><p class="mb-0">Desarrollador MCIO-Soft System &copy; 2025. Todos los derechos reservados.</p></center>
    </footer>
</body>

</html>
