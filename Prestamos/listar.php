<?php
include("../config/sesion.php");
include("../config/conexion.php");

$prestamos = $conexion->query("
SELECT p.id, u.usuario, l.titulo, p.fecha_prestamo, p.fecha_devolucion
FROM prestamos p
JOIN usuarios u ON p.usuario_id=u.id
JOIN libros l ON p.libro_id=l.id
");
?>

<h2>Historial de Préstamos</h2>
<a href="registrar.php">Registrar Préstamo</a>

<table border="1">
<tr>
    <th>Usuario</th><th>Libro</th><th>Fecha Préstamo</th><th>Fecha Devolución</th>
</tr>

<?php while ($p = $prestamos->fetch_assoc()) { ?>
<tr>
    <td><?= $p["usuario"] ?></td>
    <td><?= $p["titulo"] ?></td>
    <td><?= $p["fecha_prestamo"] ?></td>
    <td><?= $p["fecha_devolucion"] ?></td>
</tr>
<?php } ?>

</table>