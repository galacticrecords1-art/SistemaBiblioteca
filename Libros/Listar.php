<?php
include("../config/sesion.php");
include("../config/conexion.php");

$resultado = $conexion->query("SELECT * FROM libros");
?>

<h2>Lista de Libros</h2>
<a href="registrar.php">Registrar Libro</a>
<table border="1">
<tr>
    <th>Código</th><th>Título</th><th>Autor</th><th>Categoría</th><th>Acciones</th>
</tr>

<?php while ($fila = $resultado->fetch_assoc()) { ?>
<tr>
    <td><?= $fila['codigo'] ?></td>
    <td><?= $fila['titulo'] ?></td>
    <td><?= $fila['autor'] ?></td>
    <td><?= $fila['categoria'] ?></td>
    <td>
        <a href="editar.php?id=<?= $fila['id'] ?>">Editar</a> |
        <a href="eliminar.php?id=<?= $fila['id'] ?>">Eliminar</a>
    </td>
</tr>
<?php } ?>

</table>