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
        .card {
            background-color: #212529;
            border: none;
            padding: 20px;
            border-radius: 10px;
            max-width: 1000px; /* ancho máximo */
            /*margin: auto;*/      /* centra la tarjeta */
        }
        .btn-big {
            padding-top: 15px;  /* más alto arriba */
            padding-bottom: 15px; /* más alto abajo */
            font-size: 1rem; /* opcional: texto más grande */
        }
        .btn-big2 {
            padding-top: 15px;  /* más alto arriba */
            padding-bottom: 15px; /* más alto abajo */
            font-size: 1rem; /* opcional: texto más grande */
        }

        /* MEDIA QUERIES PARA RESPONSIVIDAD */
        @media (max-width: 768px) {
            .card .row > div {
                margin-bottom: 15px; /* Espacio entre los elementos apilados */
            }
            .card .row.g-2 {
                display: flex;
                flex-direction: column; /* Apila los elementos en una columna */
                gap: 0.5rem;
            }
            .card .row.g-2 .d-flex {
                flex-direction: column; /* Apila los botones verticalmente */
            }
            .btn-big, .btn-big2 {
                width: 100% !important; /* Asegura que los botones ocupen todo el ancho */
            }
            .w-auto {
                width: 100% !important; /* Asegura que los selectores ocupen todo el ancho */
            }
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="logo-section">
            <center><img src="img/banner1.png"></center>
             </div>
        <div class="row">
            <div class="menu-bar">
        <a href="index.php" class="menu-link-inicio"><i class='bx bxs-home' ></i>Inicio</a>
        <a href="lista.php" class="menu-link"><i class='bx bxs-bar-chart-alt-2' ></i>Calificaciones</a>
        <a href="registro.php" class="menu-link"><i class='bx bxs-user-plus' ></i>Registro de Alumnos</a>
      </div>
        </div>
    </div>

  <div class="container mt-4">

    <div class="banner shadow">
        <h1>Sistema de Calificaciones</h1>
    </div>

    <div class="card shadow">
        <div class="row g-2 align-items-center">
            <div class="col-md-2">
                <label for="curso" class="form-label">Curso</label>
                <select id="curso" class="form-select w-auto">
                    <option value="0">Elija el Curso</option>
                    <option value="1">PRIMERO</option>
                    <option value="2">SEGUNDO</option>
                    <option value="3">TERCERO</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="modulo" class="form-label ">Módulo</label>
                <select id="modulo" class="form-select w-auto">
                    </select>
            </div>

            <div class="col-md-3">
                <label for="trimestre" class="form-label">Listas de Alumnos x Trimestre</label>
                <select id="trimestre" class="form-select w-auto">
                    <option value="t1">Primer Trimestre</option>
                    <option value="t2">Segundo Trimestre</option>
                    <option value="t3">Tercer Trimestre</option>
                </select>
            </div>
            
            <div class="col-md-2">
                <label for="ci" class="form-label">CI</label>
                <input type="text" id="ci" class="form-control" placeholder="Ingrese el CI del alumno">
            </div>

            <div class="col-md-3 d-flex align-items-end">
                <button onclick="mostrar()" class="btn btn-primary w-100 btn-big">Mostrar lista</button>&nbsp;&nbsp;
                <button onclick="mostrarnot()" class="btn btn-primary w-100 btn-big2">Boletin de Notas</button>
            </div>
        </div>
    </div>

    <div class="col-md-8">
      <div class="mt-4" id="salida"></div>
    </div>
</div>

<script src="js/jquery.min.js"></script>
<script src="js/bootstrap.min.js"></script>

<script>
    function mostrar() {
        var c = $("#curso").val();
        var m = $("#modulo").val();
        var t = $("#trimestre").val();
        $.get("mostrar.php", {c:c, m:m, t:t}, function(html) {
            $("#salida").html(html);
        });
    }
    
    function mostrarnot() {
        var m = $("#modulo").val();
        var t = $("#trimestre").val();
        var ci = $("#ci").val(); // Obtiene el valor del campo CI
    
        if (!m && !ci) {
            $("#salida").html("<p style='color:red;'>Primero elija un curso o ingrese un CI</p>");
            return;
        }
    
        // Incluye el CI en la solicitud GET
        $.get("mostrarLisN.php", {m: m, t: t, ci: ci}, function(html) {
            $("#salida").html(html);
        });
    }

</script>

<script>
    $(document).ready(function() {
        $("#curso").change(function() {
            var cur = $("#curso").val();
            $.get("cargar.php", {cur: cur}, function(recibe) {
                $("#modulo").html(recibe);
            });
        });
    });
</script>
    <div class="background-wrapper"></div>
    <div class="background-overlay"></div>
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <footer class="text-white text-center mt-5 w-100">
      <center><p class="mb-0">Desarrollador MCIO-Soft System &copy; 2025. Todos los derechos reservados.</p></center>
    </footer>
</body>
</html>