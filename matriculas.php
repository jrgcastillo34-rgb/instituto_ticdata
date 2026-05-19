<?php
session_start();
include '../config/db.php';
// REQUISITO: Consulta a la VISTA
$resultado = mysqli_query($conexion, "SELECT * FROM vista_matriculas_detallada");
?>
<!-- El código HTML sería igual a estudiantes.php pero mostrando los datos de la vista: Estudiante, Curso y Fecha -->
