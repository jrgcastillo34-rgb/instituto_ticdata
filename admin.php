<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit(); }
include 'config/db.php';

// CONSULTAS RESUMIDAS (Requisito: Funciones Agregadas)
$est = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) as total FROM estudiantes"));
$cur = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) as total FROM cursos"));
$mat = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) as total FROM matriculas"));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrativo - TICDATA</title>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="bg-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="admin.php">TICDATA ADMIN</a>
            <div class="navbar-nav">
                <a class="nav-link" href="modulos/estudiantes.php">Estudiantes</a>
                <a class="nav-link" href="modulos/cursos.php">Cursos</a>
                <a class="nav-link" href="modulos/matriculas.php">Matrículas</a>
                <a class="nav-link text-danger" href="logout.php">Cerrar Sesión</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <h2 class="mb-4">Bienvenido, <?php echo $_SESSION['admin']; ?></h2>
        
        <!-- Tarjetas de Resumen -->
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white shadow-sm">
                    <div class="card-body text-center">
                        <h5>Estudiantes</h5>
                        <p class="display-6"><?php echo $est['total']; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white shadow-sm">
                    <div class="card-body text-center">
                        <h5>Cursos</h5>
                        <p class="display-6"><?php echo $cur['total']; ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-dark shadow-sm">
                    <div class="card-body text-center">
                        <h5>Matrículas</h5>
                        <p class="display-6"><?php echo $mat['total']; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
