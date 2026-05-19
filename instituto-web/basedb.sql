CREATE OR REPLACE VIEW vista_matriculas_detallada AS
SELECT 
    m.id_matricula,
    e.dni,
    CONCAT(e.nombre, ' ', e.apellido) AS estudiante,
    c.nombre_curso,
    m.fecha_matricula
FROM matriculas m
JOIN estudiantes e ON m.id_estudiante = e.id_estudiante
JOIN cursos c ON m.id_curso = c.id_curso;

