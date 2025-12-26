<?php
include("5recoge.php");

session_name("registro");
session_start();

if (!isset($_SESSION["registro"]) || $_SESSION["registro"] !== true) {
    header("Location: 1login.php?aviso=Debe identificarse para acceder a esta página.");
    exit();
}

include("cabeceraindex.html");

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        
        h1 {
            font-family: Arial, sans-serif;
            background: #15065b;
            color: white;
            box-sizing: border-box;
            margin: 0;
            padding: 16px;
            text-align: center;
            border-top: 1px solid #373636;
            border-bottom: 1px solid #373636;
            font-size: 60px;
        }
        
        body { 
            background-color: #fcfcfc; 
            font-family: sans-serif;
            color: #333;
        }

        .navbar {
            border-bottom: 1px solid #dee2e6;
            background-color: #ffffff !important;
            padding: 0.4rem 1rem;
        }

        .navbar-brand {
            font-size: 1.1rem;
            text-transform: uppercase;
        }

        .card {
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            box-shadow: none;
            background-color: #fff;
            margin-bottom: 2rem;
        }

        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e0e0e0;
            padding: 1rem;
            font-weight: 600;
            color: #444;
        }

        .list-group-item {
            padding: 1rem 1.5rem;
            border: none;
            border-bottom: 1px solid #f0f0f0;
            color: #555;
            text-decoration: none;
        }

        .list-group-item:last-child {
            border-bottom: none;
        }

        .list-group-item:hover {
            background-color: #f1f3f5;
            color: #0d6efd;
        }

        .btn-logout {
            font-size: 0.85rem;
            border: 1px solid #dc3545;
            color: #dc3545;
            background: transparent;
            padding: 4px 12px;
            border-radius: 4px;
        }

        .btn-logout:hover {
            background: #dc3545;
            color: white;
        }

    </style>

</head>

<body>

<!-- Titulo de la pagina -->

<div class="container">
    <div class="row mb-4 mt-5"> <div class="col text-center">
            <h2 class="fw-normal text-uppercase">Panel de Gestión MyCars</h2>
        </div>
    </div>

<!-- Tabla de tareas basicas -->

    <div class="row">
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header bg-dark text-white text-uppercase small">Configuracion basica de la BD</div>
                <div class="list-group list-group-flush">
                    <a href="db_connect.php" class="list-group-item list-group-item-action">Conectar servidor</a>
                    <a href="db_create.php" class="list-group-item list-group-item-action">Crear base de datos</a>
                    <a href="table_create_guests.php" class="list-group-item list-group-item-action">Crear tabla MyCars</a>
                    <a href="table_check_exists.php" class="list-group-item list-group-item-action">Verificar existencia de la tabla MyGuest</a>
                    <a href="table_drop.php" class="list-group-item list-group-item-action">Borrar tabla MyCars</a>
                    <a href="db_drop.php" class="list-group-item list-group-item-action">Borrar base de datos</a>
                </div>
            </div>
        </div>

<!-- Tabla de tareas de registros -->

        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header bg-dark text-white text-uppercase small">Operaciones de registros y datos</div>
                <div class="list-group list-group-flush">
                    <a href="data_insert_single.php" class="list-group-item list-group-item-action">Insertar registro simple</a>
                    <a href="data_insert_single_get_last_id.php" class="list-group-item list-group-item-action">Insertar registro simple y ver su ID</a>
                    <a href="data_insert_multiple_prepared.php" class="list-group-item list-group-item-action">Insertar registro multiple </a>
                    <a href="data_count.php" class="list-group-item list-group-item-action">Contar registros totales</a>
                    <a href="data_select_all.php" class="list-group-item list-group-item-action">Visualizar todos los datos</a>
                    <a href="data_select_orderby.php" class="list-group-item list-group-item-action">Listado ordenado por marca</a>
                </div>
            </div>
        </div>

<!-- Tabla de tareas del ejercicio 4 -->

        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header bg-dark text-white text-uppercase small">Acciones interactivas</div>
                <div class="list-group list-group-flush">
                    <a href="formulario.php" class="list-group-item list-group-item-action">Añadir nuevo vehiculo manualmente</a>
                    <a href="formulariofiltroapellido.php" class="list-group-item list-group-item-action">Filtrado por modelo</a>
                    <a href="datosordenadosformulario.php" class="list-group-item list-group-item-action">Imprimir la tabla de forma ordenada (ASC / DESC)</a>
                    <a href="idformulario.php" class="list-group-item list-group-item-action">Eliminar vehiculo por ID</a>
                    <a href="actualizarapellidoformulario.php" class="list-group-item list-group-item-action">Actualizar matricula de vehiculo</a>
                </div>
            </div>
        </div>
    </div>
</div>

<li class="nav-item ms-lg-3">
    <a class="nav-link btn btn-danger text-white px-5 py-2 mt-1 mt-lg-0" 
       href="4desconectar.php" 
       style="border-radius: 50px; background-color: #dc3545 !important; border: none;">
       <i class="fas fa-power-off me-2"></i> Desconectar
    </a>
</li>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php include("pie.html"); ?>
</body>
</html>