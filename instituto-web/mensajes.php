<?php
session_start();

// 1. SEGURIDAD: Si no hay sesión, rebota al login
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// 2. CONEXIÓN: Conectamos a la base de datos
$conexion = mysqli_connect("localhost", "root", "", "instituto_db");
// Ordenamos por ID o fecha según tu tabla (ajusté a 'id' por si 'fecha' falla)
$resultado = mysqli_query($conexion, "SELECT * FROM contactos ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración - Mensajes</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; padding: 40px; background: #f4f7f6; color: #333; }
        .header-panel { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border-radius: 10px; overflow: hidden; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #1a2a6c; color: white; text-transform: uppercase; font-size: 0.85rem; }
        tr:hover { background: #f9f9f9; }
        
        /* ESTILO PARA LA CARRERA */
        .carrera-tag { 
            background: #e3f2fd; 
            color: #1a2a6c; 
            padding: 5px 12px; 
            border-radius: 15px; 
            font-size: 0.8rem; 
            font-weight: bold; 
            border: 1px solid #bbdefb;
        }

        .btn-back { display: inline-block; margin-top: 20px; color: #1a2a6c; text-decoration: none; font-weight: bold; }
        .logout { color: #e74c3c; text-decoration: none; font-weight: bold; border: 1px solid #e74c3c; padding: 5px 15px; border-radius: 5px; transition: 0.3s; }
        .logout:hover { background: #e74c3c; color: white; }
    </style>
</head>
<body>

    <div class="header-panel">
        <h2>📥 Mensajes Recibidos</h2>
        <p>Bienvenido, <strong><?php echo $_SESSION['admin']; ?></strong> | 
           <a href="logout.php" class="logout">Cerrar Sesión</a>
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
                <th>Carrera</th> <!-- COLUMNA AÑADIDA -->
                <th>Mensaje</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php while($fila = mysqli_fetch_assoc($resultado)) { ?>
            <tr>
                <td><?php echo $fila['id']; ?></td>
                <td><strong><?php echo $fila['nombre']; ?></strong></td>
                <td><?php echo $fila['email']; ?></td>
                
                <!-- CELDA DE CARRERA AÑADIDA -->
                <td>
                    <span class="carrera-tag">
                        <?php echo !empty($fila['carrera']) ? $fila['carrera'] : 'No especificada'; ?>
                    </span>
                </td>

                <td><?php echo $fila['mensaje']; ?></td>
                
                <!-- Ajusté a 'fecha' o 'fecha_registro' según tu tabla -->
                <td><?php echo isset($fila['fecha']) ? date('d/m/Y H:i', strtotime($fila['fecha'])) : '---'; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <a href="index.html" class="btn-back">← Volver a la Web Principal</a>

</body>
</html>
