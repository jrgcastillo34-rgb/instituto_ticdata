<?php
$conexion = mysqli_connect("localhost", "root", "", "instituto_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Capturamos el nuevo campo 'carrera'
    $nombre  = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $email   = mysqli_real_escape_string($conexion, $_POST['email']);
    $carrera = mysqli_real_escape_string($conexion, $_POST['carrera']); 
    $mensaje = mysqli_real_escape_string($conexion, $_POST['mensaje']);

    // Insertamos en la nueva columna 'carrera'
    $sql = "INSERT INTO contactos (nombre, email, carrera, mensaje) 
            VALUES ('$nombre', '$email', '$carrera', '$mensaje')";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('Registro exitoso'); window.location.href='index.html';</script>";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
mysqli_close($conexion);
?>


