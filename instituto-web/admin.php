<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: login.php"); 
    exit(); 
}
include 'config/db.php'; 

// Consulta unificada
$sql_total = "SELECT 
    (SELECT COUNT(*) FROM estudiantes) as total_est,
    (SELECT COUNT(*) FROM cursos) as total_cur,
    (SELECT COUNT(*) FROM matriculas) as total_mat";
$res_total = mysqli_query($conexion, $sql_total);
$data = mysqli_fetch_assoc($res_total);

$count_est = $data['total_est'] ?? 0;
$count_cur = $data['total_cur'] ?? 0;
$count_mat = $data['total_mat'] ?? 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrativo - TICDATA</title>
    
    <!-- 1. CORRECCIÓN RUTA BOOTSTRAP (Sin ../) -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    
    <!-- 2. ICONOS (Agregado para que no se vea plano) -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">

    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { background: #1a2a6c !important; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .card { transition: all 0.3s ease; border-radius: 15px; border: none; }
        .card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.15) !important; }
        .alert-info { border-left: 5px solid #1a2a6c; background: #fff; color: #333; }
        .display-4 { font-size: 3rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="admin.php"><strong>ESCUELA TICDATA</strong></a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link active" href="admin.php">Inicio</a>
                <a class="nav-link" href="modulos/estudiantes.php">Estudiantes</a>
                <a class="nav-link" href="modulos/cursos.php">Cursos</a>
                <a class="nav-link" href="modulos/matriculas.php">Matrículas</a>
                <a class="nav-link btn btn-danger btn-sm ms-lg-3 text-white px-3" href="logout.php">Salir</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="alert alert-info shadow-sm d-flex justify-content-between align-items-center">
            <span>Bienvenido, Administrador <strong><?php echo $_SESSION['admin']; ?></strong></span>
            <span class="badge bg-dark text-white p-2">📅 <?php echo date('d/m/Y'); ?></span>
        </div>
        
        <div class="row g-4 mt-2">
            <!-- Tarjeta Estudiantes -->
            <div class="col-md-4">
                <div class="card shadow-lg text-white" style="background: linear-gradient(45deg, #1a2a6c, #2a4858);">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase opacity-75">Estudiantes</h6>
                                <h2 class="display-4 fw-bold mb-0"><?php echo $count_est; ?></h2>
                            </div>
                            <i class="bi bi-people-fill" style="font-size: 3.5rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta Cursos -->
            <div class="col-md-4">
                <div class="card shadow-lg text-white" style="background: linear-gradient(45deg, #11998e, #38ef7d);">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase opacity-75">Cursos</h6>
                                <h2 class="display-4 fw-bold mb-0"><?php echo $count_cur; ?></h2>
                            </div>
                            <i class="bi bi-book-half" style="font-size: 3.5rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta Matrículas -->
            <div class="col-md-4">
                <div class="card shadow-lg text-white" style="background: linear-gradient(45deg, #fdbb2d, #b21f1f);">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-uppercase opacity-75">Matrículas</h6>
                                <h2 class="display-4 fw-bold mb-0"><?php echo $count_mat; ?></h2>
                            </div>
                            <i class="bi bi-person-badge" style="font-size: 3.5rem; opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-5 p-5 bg-white rounded shadow-sm border-0">
            <h4 class="text-secondary fw-bold">Acciones del Sistema</h4>
            <hr class="mb-4">
            <div class="d-flex gap-3">
                <a href="modulos/estudiantes_nuevo.php" class="btn btn-primary px-4 py-2 shadow-sm">+ Nuevo Estudiante</a>
                <a href="contactos_lista.php" class="btn btn-outline-dark px-4 py-2">Ver Mensajes Registrados</a>
            </div>
        </div>
    </div>
</body>
</html>
