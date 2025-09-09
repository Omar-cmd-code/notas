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
		/* Estilos para el logo */
		.logo-section {
			text-align: center;
			margin-bottom: 2rem;
		}

		.logo-section img {
			max-width: 100%;
			height: auto;
			border-radius: 1rem;
			box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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
		
		/* ------------------------------------- */
		/* Estilos para el nuevo Navbar */
		.navbar-custom {
			background-color: transparent !important;
			border: 1px solid rgba(255, 255, 255, 0.1);
			border-radius: 0.5rem;
			padding: 0.5rem 1rem;
		}

		.navbar-toggler {
			border-color: rgba(255, 255, 255, 0.3) !important;
		}

		.navbar-toggler-icon {
			background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.55%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
		}

		.navbar-nav .nav-link {
			color: #e0e0e0;
			font-weight: 500;
			padding: 0.75rem 1.5rem;
			border-radius: 0.5rem;
			transition: all 0.3s ease;
		}
		
		.navbar-nav .nav-link:hover {
			background-color: #26D0CE;
			color: #121212;
		}

		@media (max-width: 768px) {
			.navbar-nav {
				align-items: center;
			}
			.navbar-nav .nav-link {
				width: 100%;
				text-align: center;
			}
		}

		/* Ocultar el menu-bar original para evitar duplicados */
		.menu-bar {
			display: none;
		}
	</style>
</head>
<body>
	<div class="container">
		 <div class="logo-section">
			<img src="img/banner1.png">
			 </div>
		<div class="row">
			<nav class="navbar navbar-expand-md navbar-dark navbar-custom">
				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>
				<div class="collapse navbar-collapse justify-content-center" id="navbarNav">
					<ul class="navbar-nav">
						<li class="nav-item">
							<a class="nav-link" href="index.php"><i class='bx bxs-home' ></i> Inicio</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="lista.php"><i class='bx bxs-bar-chart-alt-2' ></i> Calificaciones</a>
						</li>
						<li class="nav-item">
							<a class="nav-link" href="registro.php"><i class='bx bxs-user-plus' ></i> Registro de Alumnos</a>
						</li>
					</ul>
				</div>
			</nav>
		</div>
	</div>
    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>