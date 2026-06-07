<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$page = isset($_GET['page']) ? $_GET['page'] : 'bienvenida';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DIPP - UNAH | Panel de Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
    <!-- Estilos adicionales para forzar el fondo azul en el sidebar y todos sus hijos -->
    <style>
        /* Fuerza el fondo azul en el nav y todo su interior */
        .sidebar, 
        .sidebar .position-sticky,
        .sidebar .nav,
        .sidebar ul,
        .sidebar li,
        .sidebar .nav-link {
            background-color: #003366 !important;
        }
        /* Opcional: asegura que los hr también se vean bien */
        .sidebar hr {
            background-color: #ffffff;
            opacity: 0.3;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar con estilo inline y clases reforzadas -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar vh-100" style="background-color: #003366 !important;">
                <div class="position-sticky pt-3">
                    <h5 class="text-white text-center">
                        <i class="bi bi-building"></i> UNAH
                    </h5>
                    <hr class="text-white">
                    <ul class="nav flex-column">
                        <li class="nav-item"><a class="nav-link text-white" href="dashboard.php?page=historial"><i class="bi bi-journal-bookmark-fill"></i> Historial Académico</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="dashboard.php?page=solicitudes"><i class="bi bi-envelope-paper"></i> Solicitudes</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="dashboard.php?page=matricula"><i class="bi bi-calendar-check"></i> Matrícula</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="dashboard.php?page=suficiencias"><i class="bi bi-trophy"></i> Suficiencias</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="dashboard.php?page=censo"><i class="bi bi-bar-chart-steps"></i> Censo de Matrícula</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="dashboard.php?page=calificaciones"><i class="bi bi-star-half"></i> Ver Calificaciones</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="dashboard.php?page=programacion"><i class="bi bi-clock-history"></i> Programación Académica</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="dashboard.php?page=cambio_clave_correo"><i class="bi bi-envelope-at"></i> Cambio de Clave del Correo</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="dashboard.php?page=cambio_clave"><i class="bi bi-key"></i> Cambio de Clave</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="dashboard.php?page=horas140"><i class="bi bi-clock"></i> Horas Artículo 140</a></li>
                        <li class="nav-item"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right"></i> Cerrar Sesión</a></li>
                    </ul>
                </div>
            </nav>

            <!-- Main content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2" style="color: #003366;">Bienvenido, <?= htmlspecialchars($_SESSION['nombre_completo']) ?> - UNAH</h1>
                    <p class="text-muted"><?= htmlspecialchars($_SESSION['correo']) ?></p>
                </div>
                
                <div class="content">
                    <?php
                    $allowed_pages = ['historial', 'solicitudes', 'matricula', 'suficiencias', 'censo', 'calificaciones', 'programacion', 'cambio_clave_correo', 'cambio_clave', 'horas140', 'bienvenida'];
                    if(in_array($page, $allowed_pages)) {
                        if($page == 'bienvenida') {
                            echo "<div class='alert alert-info'>Seleccione una opción del menú lateral.</div>";
                        } else {
                            include "modules/$page/index.php";
                        }
                    } else {
                        echo "<div class='alert alert-danger'>Módulo no encontrado.</div>";
                    }
                    ?>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>