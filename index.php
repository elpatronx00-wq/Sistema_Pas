<?php
session_start();
require_once "database.php";

// Si no hay sesión, se queda en el login
if (!isset($_SESSION["usuario_pas"])) {
    include "login.php";
    exit();
}

// Capturar la vista actual (Por defecto: dashboard)
$route = isset($_GET["view"]) ? $_GET["view"] : "dashboard";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema PAS | Alimentos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>

    <div class="d-flex" id="wrapper">
        <?php include "sidebar.php"; ?>

        <div id="page-content-wrapper" class="w-100 d-flex flex-column" style="min-height: 100vh;">
            <?php include "header.php"; ?>

            <div class="container-fluid p-4">
                <?php
                // LISTA DE TODAS LAS FUNCIONES PERMITIDAS EN LA RAÍZ (INCLUYE REPORTES_MENSUALES)
                $allowed = ['dashboard', 'consumo', 'bodega', 'entradas', 'proveedores', 'reportes', 'reportes_mensuales', 'bitacora'];
                
                if (in_array($route, $allowed) && file_exists($route . ".php")) {
                    include $route . ".php";
                } else {
                    include "dashboard.php"; // Vista por defecto si hay error o no se encuentra la página
                }
                ?>
            </div>
            
            <?php include "footer.php"; ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="app.js"></script>
</body>
</html>