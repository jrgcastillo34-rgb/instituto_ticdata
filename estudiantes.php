<?php
session_start();
include '../config/db.php';

// Lógica para ELIMINAR (Requisito: CRUD)
if(isset($_GET['del'])){
    $id = $_GET['del'];
    $stmt = mysqli_prepare($conexion, "DELETE FROM estudiantes WHERE id_estudiante = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    header("Location: estudiantes.php?msg=Eliminado");
}

// Leer Estudiantes
$resultado = mysqli_query($conexion, "SELECT * FROM estudiantes");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <link href="https://jsdelivr.net" rel="stylesheet">
</head>
<body class="p-5">
    <div class="container">
        <div class="d-flex justify-content-between mb-3">
            <h3>Gestión de Estudiantes</h3>
            <a href="../admin.php" class="btn btn-secondary">Volver</a>
        </div>

        <table class="table table-hover shadow-sm bg-white">
            <thead class="table-dark">
                <tr>
                    <th>ID</th> <th>DNI</th> <th>Nombre</th> <th>Apellido</th> <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($f = mysqli_fetch_assoc($resultado)) { ?>
                <tr>
                    <td><?php echo $f['id_estudiante']; ?></td>
                    <td><?php echo $f['dni']; ?></td>
                    <td><?php echo $f['nombre']; ?></td>
                    <td><?php echo $f['apellido']; ?></td>
                    <td>
                        <a href="estudiantes_editar.php?id=<?php echo $f['id_estudiante']; ?>" class="btn btn-sm btn-warning">Editar</a>
                        <a href="estudiantes.php?del=<?php echo $f['id_estudiante']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">X</a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
