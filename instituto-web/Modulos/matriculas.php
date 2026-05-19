<?php
session_start();
if (!isset($_SESSION['admin'])) { 
    header("Location: ../login.php"); 
    exit(); 
}
include '../config/db.php';

// REQUISITO TÉCNICO: Uso de VISTA y JOIN
$resultado = mysqli_query($conexion, "SELECT * FROM vista_matriculas_detallada ORDER BY id_matricula DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Matrículas - TICDATA</title>
    <!-- CARGA LOCAL PARA MÁXIMA VELOCIDAD -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="bg-light p-4">
    <div class="container bg-white p-4 rounded shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="text-primary mb-0">Gestión de Matrículas</h3>
                <small class="text-muted">Reporte generado desde Vista SQL con JOIN</small>
            </div>
            <div>
                <a href="matriculas_nuevo.php" class="btn btn-success">+ Nueva Matrícula</a>
                <a href="../admin.php" class="btn btn-secondary">Volver</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>DNI</th>
                        <th>Estudiante</th>
                        <th>Curso</th>
                        <th>Fecha de Registro</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($resultado) > 0): ?>
                        <?php while($f = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <td><?php echo $f['id_matricula']; ?></td>
                            <td><span class="badge bg-secondary"><?php echo $f['dni']; ?></span></td>
                            <td class="fw-bold"><?php echo $f['estudiante']; ?></td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    <?php echo $f['nombre_curso']; ?>
                                </span>
                            </td>
                            <td><?php echo date('d/m/Y', strtotime($f['fecha_matricula'])); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted p-4">
                                No se encontraron registros de matrículas.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Aquí eliminamos la línea de jsdelivr que causaba la lentitud -->
</body>
</html>
