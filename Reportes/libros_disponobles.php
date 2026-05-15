<?php
include("../config/sesion.php");
include("../config/conexion.php");

$libros = $conexion->query("SELECT * FROM libros WHERE cantidad > 0");
?>

<h2>Reporte: Libros Disponibles</h2>

<table border="1">
<tr>
    <th>Título</th><th>Autor</th><th>Categoría</th><th>Disponibles</th>
</tr>

<?php while ($l = $libros->fetch_assoc()) { ?>
<tr>
    <td><?= $l["titulo"] ?></td>
    <td><?= $l["autor"] ?></td>
    <td><?= $l["categoria"] ?></td>
    <td><?= $l["cantidad"] ?></td>
</tr>
<?php } ?>

</table>