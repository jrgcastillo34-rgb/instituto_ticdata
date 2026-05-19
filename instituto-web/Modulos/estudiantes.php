<?php
session_start();
// 1. Seguridad: Evitar acceso directo sin login
if (!isset($_SESSION['admin'])) { 
    header("Location: ../login.php"); 
    exit(); 
}

include '../config/db.php';

// 2. Lógica para ELIMINAR (CRUD con Prepared Statements)
if(isset($_GET['del'])){
    $id = $_GET['del'];
    $stmt = mysqli_prepare($conexion, "DELETE FROM estudiantes WHERE id_estudiante = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt); // Cerrar para liberar memoria
    header("Location: estudiantes.php?msg=Eliminado");
    exit();
}

// 3. Leer Estudiantes (Optimización: Solo traer campos necesarios)
$resultado = mysqli_query($conexion, "SELECT id_estudiante, dni, nombre, apellido FROM estudiantes ORDER BY id_estudiante DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Estudiantes - TICDATA</title>
    <!-- OPTIMIZACIÓN: Link de Bootstrap corregido y completo -->
<link rel="stylesheet" href="../css/bootstrap.min.css">
</head>
<body class="bg-light p-4">
    <div class="container bg-white p-4 rounded shadow-sm">
        <div class="d-flex justify-content-between align-items: center; mb-4">
            <h3 class="text-primary mb-0">Gestión de Estudiantes</h3>
            <div>
                <a href="estudiantes_nuevo.php" class="btn btn-success">+ Nuevo</a>
                <a href="../admin.php" class="btn btn-secondary">Volver al Panel</a>
            </div>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Operación realizada: <strong><?php echo $_SERVER['REQUEST_METHOD'] == 'GET' ? htmlspecialchars($_GET['msg']) : ''; ?></strong>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th> 
                        <th>DNI</th> 
                        <th>Nombre</th> 
                        <th>Apellido</th> 
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($resultado) > 0): ?>
                        <?php while($f = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <td><?php echo $f['id_estudiante']; ?></td>
                            <td><span class="badge bg-light text-dark border"><?php echo $f['dni']; ?></span></td>
                            <td><?php echo $f['nombre']; ?></td>
                            <td><?php echo $f['apellido']; ?></td>
                            <td class="text-center">
                                <a href="estudiantes_editar.php?id=<?php echo $f['id_estudiante']; ?>" class="btn btn-sm btn-warning">Editar</a>
                                <a href="estudiantes.php?del=<?php echo $f['id_estudiante']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Está seguro de eliminar este registro?')">Eliminar</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">No hay estudiantes registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Script opcional para cerrar alertas de Bootstrap -->
</body>
</html>
