<?php
// CONEXIÓN A LA BASE DE DATOS
$conexion = mysqli_connect("localhost", "root", "", "instituto_db");
if (!$conexion) { die("Error de conexión: " . mysqli_connect_error()); }

// CONSULTA DE DATOS
$resultado = mysqli_query($conexion, "SELECT * FROM contactos ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrativo - TICDATA</title>
<link rel="stylesheet" href="../css/bootstrap.min.css">
    <style>
        .admin-container { padding: 50px 20px; max-width: 1200px; margin: auto; }
        .data-table { width: 100%; border-collapse: collapse; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .data-table th { background: #1a2a6c; color: white; padding: 15px; text-align: left; }
        .data-table td { padding: 15px; border-bottom: 1px solid #eee; }
        .carrera-tag { background: #e3f2fd; color: #1a2a6c; padding: 4px 10px; border-radius: 15px; font-size: 0.85rem; font-weight: bold; }
    </style>
</head>
<body class="bg-light">
    <div class="admin-container">
        <header class="flex-header" style="display:flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h2>Bandeja de Mensajes Registrados</h2>
            <a href="index.html" class="btn-submit" style="width: auto; padding: 10px 20px; text-decoration: none; background: #cc0000; color: white; border-radius: 5px;">Cerrar Sesión</a>
        </header>

        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>carrera</th>
                    <th>Mensaje</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                // BUCLE DINÁMICO
                while($fila = mysqli_fetch_assoc($resultado)) { 
                ?>
                <tr>
                    <td><?php echo $fila['id']; ?></td>
                    <td><?php echo $fila['nombre']; ?></td>
                    <td><?php echo $fila['email']; ?></td>
                    <td><span class="carrera-tag"><?php echo $fila['carrera']; ?></span></td>
                    <td><?php echo $fila['mensaje']; ?></td>
                    <td><?php echo $fila['fecha_registro']; ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php mysqli_close($conexion); ?>
