<?php
include("../config/sesion.php");
include("../config/conexion.php");

$usuarios = $conexion->query("SELECT * FROM usuarios");
?>

<h2>Lista de Usuarios</h2>
<a href="registrar.php">Registrar Usuario</a>

<table border="1">
<tr>
    <th>Usuario</th><th>Correo</th><th>Rol</th><th>Acciones</th>
</tr>

<?php while ($u = $usuarios->fetch_assoc()) { ?>
<tr>
    <td><?= $u["usuario"] ?></td>
    <td><?= $u["email"] ?></td>
    <td><?= $u["rol"] ?></td>
    <td>
        <a href="editar.php?id=<?= $u["id"] ?>">Editar</a> |
        <a href="eliminar.php?id=<?= $u["id"] ?>">Eliminar</a>
    </td>
</tr>
<?php } ?>

</table>