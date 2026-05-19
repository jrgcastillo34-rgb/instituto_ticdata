<?php
session_start();
if (!isset($_SESSION['admin'])) { header("Location: ../login.php"); exit(); }
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dni = $_POST['dni'];
    $nom = $_POST['nombre'];
    $ape = $_POST['apellido'];

    // REQUISITO: Prepared Statement para inserción segura
    $stmt = mysqli_prepare($conexion, "INSERT INTO estudiantes (dni, nombre, apellido) VALUES (?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sss", $dni, $nom, $ape);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: estudiantes.php?msg=Registrado");
    } else {
        $error = "Error al registrar el estudiante.";
    }
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nuevo Estudiante - TICDATA</title>
<link rel="stylesheet" href="../css/bootstrap.min.css">

</head>
<body class="bg-light p-5">
    <div class="container" style="max-width: 500px;">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Registrar Estudiante</h4>
            </div>
            <div class="card-body">
                <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">DNI</label>
                        <input type="text" name="dni" class="form-control" maxlength="15" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nombres</label>
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Apellidos</label>
                        <input type="text" name="apellido" class="form-control" required>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="estudiantes.php" class="btn btn-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-success">Guardar Estudiante</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
